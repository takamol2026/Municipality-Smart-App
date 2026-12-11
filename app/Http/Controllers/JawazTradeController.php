<?php

namespace App\Http\Controllers;

use App\Enums\RecordStatus;
use App\Models\JawazGroup;
use App\Models\JawazTrade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** «نرخ‌نامه‌ها ← صنف‌های جواز»: every trade with its price in categories 1–3. */
class JawazTradeController extends Controller
{
    public function index(Request $request): View
    {
        $trades = JawazTrade::query()
            ->with('group')
            ->when($request->filled('group'), fn ($query) => $query->where('jawaz_trades.jawaz_group_id', (int) $request->query('group')))
            ->when($request->filled('name'), function ($query) use ($request) {
                $term = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim((string) $request->query('name'))).'%';
                $query->where(fn ($query) => $query->where('jawaz_trades.name', 'like', $term)->orWhere('jawaz_trades.name_en', 'like', $term));
            })
            ->when(in_array($request->query('status'), ['active', 'inactive'], true), fn ($query) => $query->where('jawaz_trades.status', $request->query('status')))
            ->join('jawaz_groups', 'jawaz_groups.id', '=', 'jawaz_trades.jawaz_group_id')
            ->orderBy('jawaz_groups.number')
            ->orderBy('jawaz_trades.sort_order')
            ->orderBy('jawaz_trades.id')
            ->select('jawaz_trades.*')
            ->paginate(25)
            ->withQueryString();

        $groups = $this->groups();

        return view('jawaz-trades.index', compact('trades', 'groups'));
    }

    public function create(Request $request): View
    {
        $groups = $this->groups();
        $selectedGroup = (int) $request->query('group', 0);

        return view('jawaz-trades.create', compact('groups', 'selectedGroup'));
    }

    public function store(Request $request): RedirectResponse
    {
        $trade = JawazTrade::query()->create($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()
            ->route('jawaz-trades.index', ['group' => $trade->jawaz_group_id])
            ->with('success', __('tariffs.trade_saved'));
    }

    public function edit(JawazTrade $jawazTrade): View
    {
        $trade = $jawazTrade;
        $groups = $this->groups();

        return view('jawaz-trades.edit', compact('trade', 'groups'));
    }

    public function update(Request $request, JawazTrade $jawazTrade): RedirectResponse
    {
        $jawazTrade->update($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()
            ->route('jawaz-trades.index', ['group' => $jawazTrade->jawaz_group_id])
            ->with('success', __('tariffs.trade_updated'));
    }

    public function destroy(JawazTrade $jawazTrade): RedirectResponse
    {
        $group = $jawazTrade->jawaz_group_id;
        $jawazTrade->delete();

        return redirect()
            ->route('jawaz-trades.index', ['group' => $group])
            ->with('success', __('tariffs.trade_deleted'));
    }

    /**
     * @return \Illuminate\Support\Collection<int, JawazGroup>
     */
    private function groups()
    {
        return JawazGroup::query()->orderBy('number')->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $price = ['required', 'integer', 'min:0', 'max:100000000'];

        $validated = $request->validate([
            'jawaz_group_id' => ['required', 'integer', Rule::exists('jawaz_groups', 'id')],
            'name' => ['required', 'string', 'max:500'],
            'name_en' => ['nullable', 'string', 'max:500'],
            'price_1' => $price,
            'price_2' => $price,
            'price_3' => $price,
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::enum(RecordStatus::class)],
        ], [], [
            'jawaz_group_id' => __('tariffs.group'),
            'name' => __('tariffs.name_fa'),
            'name_en' => __('tariffs.name_en'),
            'price_1' => __('tariffs.category_n', ['n' => 1]),
            'price_2' => __('tariffs.category_n', ['n' => 2]),
            'price_3' => __('tariffs.category_n', ['n' => 3]),
        ]);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}
