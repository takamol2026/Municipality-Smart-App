<?php

namespace App\Http\Controllers;

use App\Enums\RecordStatus;
use App\Http\Requests\OrganizationChartStoreValidation;
use App\Http\Requests\OrganizationChartUpdateValidation;
use App\Models\OrganizationChart;
use App\Support\StoredImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrganizationChartController extends Controller
{
    public function index(Request $request): View
    {
        $charts = OrganizationChart::query()
            ->with('user')
            ->when($request->filled('description'), function ($query) use ($request) {
                $query->where('description', 'like', '%'.$request->string('description').'%');
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('organization-charts.index', compact('charts'));
    }

    public function create(): View
    {
        return view('organization-charts.create');
    }

    public function store(OrganizationChartStoreValidation $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['image'] = StoredImage::store($request->file('image'), 'organization-charts');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = RecordStatus::from($validated['status']);
        $validated['user_id'] = $request->user()->id;

        OrganizationChart::query()->create($validated);

        return redirect()
            ->route('organization-charts.index')
            ->with('success', __('organization_charts.saved'));
    }

    public function downloadImage(OrganizationChart $organizationChart): StreamedResponse
    {
        abort_unless($organizationChart->image && Storage::disk('public')->exists($organizationChart->image), 404);

        return Storage::disk('public')->download($organizationChart->image, basename($organizationChart->image));
    }

    public function edit(OrganizationChart $organizationChart): View
    {
        return view('organization-charts.edit', [
            'chart' => $organizationChart,
        ]);
    }

    public function update(OrganizationChartUpdateValidation $request, OrganizationChart $organizationChart): RedirectResponse
    {
        $validated = $request->validated();
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['status'] = RecordStatus::from($validated['status']);

        if ($request->hasFile('image')) {
            $this->deleteImage($organizationChart->image);
            $validated['image'] = StoredImage::store($request->file('image'), 'organization-charts');
        } else {
            unset($validated['image']);
        }

        $organizationChart->update($validated);

        return redirect()
            ->route('organization-charts.index')
            ->with('success', __('organization_charts.updated'));
    }

    public function destroy(OrganizationChart $organizationChart): RedirectResponse
    {
        $this->deleteImage($organizationChart->image);
        $organizationChart->delete();

        return redirect()
            ->route('organization-charts.index')
            ->with('success', __('organization_charts.deleted'));
    }

    private function deleteImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
