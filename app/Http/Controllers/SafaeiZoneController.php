<?php

namespace App\Http\Controllers;

use App\Enums\RecordStatus;
use App\Models\SafaeiZone;
use App\Support\Tariffs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** «نرخ‌نامه‌ها ← ساحات صفایی»: zones of each district with their land grades. */
class SafaeiZoneController extends Controller
{
    public function index(Request $request): View
    {
        $zones = SafaeiZone::query()
            ->when($request->filled('district'), fn ($query) => $query->where('district_number', (int) $request->query('district')))
            ->when($request->filled('name'), function ($query) use ($request) {
                $term = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim((string) $request->query('name')));
                $query->where('location', 'like', '%'.$term.'%');
            })
            ->when(in_array($request->query('status'), ['active', 'inactive'], true), fn ($query) => $query->where('status', $request->query('status')))
            ->orderBy('district_number')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        $settings = Tariffs::settings();

        return view('safaei-zones.index', compact('zones', 'settings'));
    }

    public function create(): View
    {
        $settings = Tariffs::settings();

        return view('safaei-zones.create', compact('settings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $zone = SafaeiZone::query()->create($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()
            ->route('safaei-zones.index', ['district' => $zone->district_number])
            ->with('success', __('tariffs.zone_saved'));
    }

    public function edit(SafaeiZone $safaeiZone): View
    {
        $zone = $safaeiZone;
        $settings = Tariffs::settings();

        return view('safaei-zones.edit', compact('zone', 'settings'));
    }

    public function update(Request $request, SafaeiZone $safaeiZone): RedirectResponse
    {
        $safaeiZone->update($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()
            ->route('safaei-zones.index', ['district' => $safaeiZone->district_number])
            ->with('success', __('tariffs.zone_updated'));
    }

    public function destroy(SafaeiZone $safaeiZone): RedirectResponse
    {
        $district = $safaeiZone->district_number;
        $safaeiZone->delete();

        return redirect()
            ->route('safaei-zones.index', ['district' => $district])
            ->with('success', __('tariffs.zone_deleted'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $grades = config('tariffs.grades');

        $validated = $request->validate([
            'district_number' => ['required', 'integer', 'min:1', 'max:'.config('tariffs.max_district')],
            'location' => ['required', 'string', 'max:3000'],
            'commercial_grade' => ['required', 'integer', Rule::in($grades)],
            'residential_grade' => ['required', 'integer', Rule::in($grades)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::enum(RecordStatus::class)],
        ], [], [
            'district_number' => __('tariffs.district'),
            'location' => __('tariffs.location'),
            'commercial_grade' => __('tariffs.commercial_grade'),
            'residential_grade' => __('tariffs.residential_grade'),
        ]);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}
