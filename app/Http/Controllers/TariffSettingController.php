<?php

namespace App\Http\Controllers;

use App\Models\SafaeiZone;
use App\Models\JawazTrade;
use App\Models\TariffSetting;
use App\Support\Tariffs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * «نرخ‌نامه‌ها ← تنظیمات»: safaei rates, land prices by grade, building prices
 * and heights, balcony price, and the small-shop rule of the trade licence.
 */
class TariffSettingController extends Controller
{
    public function index(): View
    {
        $values = Tariffs::settings();
        $last = TariffSetting::query()->with('user')->latest('updated_at')->first();
        $zoneCount = SafaeiZone::query()->count();
        $tradeCount = JawazTrade::query()->count();

        return view('tariffs.settings', compact('values', 'last', 'zoneCount', 'tradeCount'));
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (config('tariffs.settings') as $key => [$label, $min, $max]) {
            $rules[$key] = ['required', 'numeric', 'min:'.$min, 'max:'.$max];
        }

        $attributes = [];
        foreach (config('tariffs.settings') as $key => [$label]) {
            $attributes[$key] = __($label);
        }

        $validated = $request->validate($rules, [], $attributes);
        $userId = $request->user()->id;

        DB::transaction(function () use ($validated, $userId) {
            foreach ($validated as $key => $value) {
                $setting = TariffSetting::query()->firstOrNew(['key' => $key]);
                $setting->value = (float) $value;
                if ($setting->isDirty('value') || ! $setting->exists) {
                    $setting->user_id = $userId;
                    $setting->save(); // audit log + cache flush through model events
                }
            }
        });

        Tariffs::flush();

        return redirect()
            ->route('tariff-settings.index')
            ->with('success', __('tariffs.settings_saved'));
    }
}
