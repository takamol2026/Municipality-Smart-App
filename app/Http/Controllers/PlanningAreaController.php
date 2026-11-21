<?php

namespace App\Http\Controllers;

use App\Enums\PlanningPhotoSubject;
use App\Http\Requests\PlanningPassageStoreValidation;
use App\Http\Requests\PlanningPassageUpdateValidation;
use App\Http\Requests\PlanningPhotoStoreValidation;
use App\Models\District;
use App\Models\PlanningAreaPhoto;
use App\Models\PlanningPassage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PlanningAreaController extends Controller
{
    public function index(Request $request): View
    {
        $districts = District::query()
            ->withCount([
                'planningPassages',
                'planningPhotos as district_photo_count' => fn ($query) => $query->where('subject', PlanningPhotoSubject::District),
                'planningPhotos as passage_photo_count' => fn ($query) => $query->where('subject', PlanningPhotoSubject::Passage),
            ])
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->string('name').'%');
            })
            ->when($request->filled('lang'), function ($query) use ($request) {
                $query->where('lang', $request->string('lang'));
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('planning-areas.index', compact('districts'));
    }

    public function show(Request $request, District $district): View
    {
        $passages = $district->planningPassages()
            ->withCount('photos')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $selected = $request->filled('passage')
            ? $passages->firstWhere('id', (int) $request->query('passage'))
            : null;

        $photos = $selected
            ? $selected->photos()->latest('id')->get()
            : $district->planningPhotos()
                ->where('subject', PlanningPhotoSubject::District)
                ->latest('id')
                ->get();

        $districtPhotoCount = $selected
            ? $district->planningPhotos()->where('subject', PlanningPhotoSubject::District)->count()
            : $photos->count();

        return view('planning-areas.show', compact(
            'district',
            'passages',
            'selected',
            'photos',
            'districtPhotoCount'
        ));
    }

    public function storePassage(PlanningPassageStoreValidation $request, District $district): RedirectResponse
    {
        $passage = $district->planningPassages()->create([
            'name' => $request->validated('name'),
            'sort_order' => 0,
            'user_id' => $request->user()->id,
        ]);

        return redirect()
            ->to($this->pageUrl($district, $passage->id))
            ->with('success', __('planning.passage_saved'));
    }

    public function updatePassage(PlanningPassageUpdateValidation $request, District $district, PlanningPassage $passage): RedirectResponse
    {
        abort_unless($passage->district_id === $district->id, 404);

        $passage->update([
            'name' => $request->validated('name'),
        ]);

        return redirect()
            ->to($this->pageUrl($district, $passage->id))
            ->with('success', __('planning.passage_updated'));
    }

    public function destroyPassage(District $district, PlanningPassage $passage): RedirectResponse
    {
        abort_unless($passage->district_id === $district->id, 404);

        $passage->load('photos');

        foreach ($passage->photos as $photo) {
            $this->deleteStored($photo->path);
            $photo->delete();
        }

        $passage->delete();

        return redirect()
            ->route('planning-areas.show', $district)
            ->with('success', __('planning.passage_deleted'));
    }

    public function storePhoto(PlanningPhotoStoreValidation $request, District $district): RedirectResponse
    {
        $subject = PlanningPhotoSubject::from($request->string('subject')->toString());
        $passageId = $subject === PlanningPhotoSubject::Passage
            ? (int) $request->input('planning_passage_id')
            : null;
        $file = $request->file('photo');
        $path = $file->store('planning-areas', 'public');

        if ($path === false) {
            return back()->withInput()->with('error', __('planning.upload_failed'));
        }

        $district->planningPhotos()->create([
            'planning_passage_id' => $passageId,
            'subject' => $subject,
            'path' => $path,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize() ?: 0,
            'user_id' => $request->user()->id,
        ]);

        return redirect()
            ->to($this->pageUrl($district, $passageId))
            ->with('success', __('planning.photo_saved'));
    }

    public function image(District $district, PlanningAreaPhoto $photo): BinaryFileResponse
    {
        abort_unless(
            $photo->district_id === $district->id
            && $photo->path
            && Storage::disk('public')->exists($photo->path),
            404
        );

        $name = str_replace(['"', "\r", "\n"], '', $photo->original_name ?: basename($photo->path));

        return response()->file(Storage::disk('public')->path($photo->path), [
            'Content-Type' => $photo->mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$name.'"',
        ]);
    }

    public function destroyPhoto(District $district, PlanningAreaPhoto $photo): RedirectResponse
    {
        abort_unless($photo->district_id === $district->id, 404);

        $passageId = $photo->subject === PlanningPhotoSubject::Passage ? $photo->planning_passage_id : null;
        $this->deleteStored($photo->path);
        $photo->delete();

        return redirect()
            ->to($this->pageUrl($district, $passageId))
            ->with('success', __('planning.photo_deleted'));
    }

    private function pageUrl(District $district, ?int $passageId = null): string
    {
        $parameters = ['district' => $district];

        if ($passageId) {
            $parameters['passage'] = $passageId;
        }

        return route('planning-areas.show', $parameters);
    }

    private function deleteStored(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
