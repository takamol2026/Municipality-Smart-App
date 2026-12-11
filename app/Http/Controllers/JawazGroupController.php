<?php

namespace App\Http\Controllers;

use App\Enums\RecordStatus;
use App\Models\JawazGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** «نرخ‌نامه‌ها ← گروپ‌های جواز»: the groups of the trade-licence tariff. */
class JawazGroupController extends Controller
{
    public function index(): View
    {
        $groups = JawazGroup::query()->withCount('trades')->orderBy('number')->get();

        return view('jawaz-groups.index', compact('groups'));
    }

    public function create(): View
    {
        return view('jawaz-groups.create');
    }

    public function store(Request $request): RedirectResponse
    {
        JawazGroup::query()->create($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('jawaz-groups.index')->with('success', __('tariffs.group_saved'));
    }

    public function edit(JawazGroup $jawazGroup): View
    {
        $group = $jawazGroup;

        return view('jawaz-groups.edit', compact('group'));
    }

    public function update(Request $request, JawazGroup $jawazGroup): RedirectResponse
    {
        $jawazGroup->update($this->validated($request, $jawazGroup) + ['user_id' => $request->user()->id]);

        return redirect()->route('jawaz-groups.index')->with('success', __('tariffs.group_updated'));
    }

    public function destroy(JawazGroup $jawazGroup): RedirectResponse
    {
        if ($jawazGroup->trades()->exists()) {
            return back()->with('error', __('tariffs.group_has_trades'));
        }

        $jawazGroup->delete();

        return redirect()->route('jawaz-groups.index')->with('success', __('tariffs.group_deleted'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?JawazGroup $group = null): array
    {
        return $request->validate([
            'number' => ['required', 'integer', 'min:1', 'max:999', Rule::unique('jawaz_groups', 'number')->ignore($group?->id)],
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::enum(RecordStatus::class)],
        ], [], [
            'number' => __('tariffs.group_number'),
            'name' => __('tariffs.name_fa'),
            'name_en' => __('tariffs.name_en'),
        ]);
    }
}
