<?php

namespace App\Http\Controllers;

use App\Enums\ParticipationStatus;
use App\Http\Requests\ParticipationUpdateValidation;
use App\Models\Participation;
use Illuminate\Http\RedirectResponse;
use App\Support\SubmissionSearch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ParticipationController extends Controller
{
    public function index(Request $request): View
    {
        $participations = Participation::query()
            ->with('district')
            ->when($request->filled('name'), function ($query) use ($request) {
                SubmissionSearch::apply($query, $request->string('name')->toString());
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('participations.index', compact('participations'));
    }

    public function update(ParticipationUpdateValidation $request, Participation $participation): RedirectResponse
    {
        $participation->update([
            'status' => ParticipationStatus::from($request->validated('status')),
        ]);

        return redirect()
            ->back()
            ->with('success', __('participations.status_updated'));
    }

    public function downloadImage(Participation $participation): StreamedResponse
    {
        abort_unless($participation->image && Storage::disk('public')->exists($participation->image), 404);

        return Storage::disk('public')->download($participation->image, basename($participation->image));
    }
}
