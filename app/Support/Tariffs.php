<?php

namespace App\Support;

use App\Enums\RecordStatus;
use App\Models\JawazGroup;
use App\Models\SafaeiZone;
use App\Models\TariffSetting;
use Illuminate\Support\Facades\Cache;

/**
 * The tariffs of the mobile app's calculators (safaei and trade licence),
 * read from the tables the admin panel edits and sent by GET /api/tariffs.
 * The answer is cached and cleared whenever a tariff is saved or deleted.
 */
class Tariffs
{
    private const CACHE_KEY = 'api.tariffs.v1';

    /** Uses that have a safaei rate. */
    public const USES = ['residential', 'commercial', 'government', 'industrial'];

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, mixed>
     */
    public static function payload(): array
    {
        return Cache::remember(
            self::CACHE_KEY,
            max(1, (int) config('tariffs.cache_seconds', 3600)),
            fn () => self::build(),
        );
    }

    /**
     * Every setting: the saved value, or the document's value when missing.
     *
     * @return array<string, float>
     */
    public static function settings(): array
    {
        $defaults = (require database_path('data/herat_tariffs.php'))['settings'];
        $saved = TariffSetting::query()->pluck('value', 'key')->all();

        $values = [];
        foreach (array_keys(config('tariffs.settings', [])) as $key) {
            $values[$key] = (float) ($saved[$key] ?? $defaults[$key] ?? 0);
        }

        return $values;
    }

    /**
     * @return array<string, mixed>
     */
    private static function build(): array
    {
        $s = self::settings();

        $rates = [];
        foreach (self::USES as $use) {
            // Stored in percent; the app wants the multiplier (0.3 % → 0.003).
            $rates[$use] = round($s['safaei_rate_'.$use] / 100, 8);
        }

        $land = ['residential' => [], 'commercial' => []];
        foreach (config('tariffs.grades') as $grade) {
            $land['residential'][(string) $grade] = $s['safaei_land_residential_'.$grade];
            $land['commercial'][(string) $grade] = $s['safaei_land_commercial_'.$grade];
        }

        $buildings = [];
        foreach (config('tariffs.building_types') as $type) {
            $buildings[$type] = [
                'price' => $s['safaei_building_'.$type.'_price'],
                'height' => $s['safaei_building_'.$type.'_height'],
            ];
        }

        $districts = [];
        SafaeiZone::query()
            ->where('status', RecordStatus::Active)
            ->orderBy('district_number')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->each(function (SafaeiZone $zone) use (&$districts) {
                $districts[$zone->district_number][] = [
                    'id' => $zone->id,
                    'location' => $zone->location,
                    'commercial_grade' => $zone->commercial_grade,
                    'residential_grade' => $zone->residential_grade,
                ];
            });

        $groups = JawazGroup::query()
            ->where('status', RecordStatus::Active)
            ->with(['trades' => fn ($query) => $query
                ->where('status', RecordStatus::Active)
                ->orderBy('sort_order')
                ->orderBy('id')])
            ->orderBy('number')
            ->get()
            ->filter(fn (JawazGroup $group) => $group->trades->isNotEmpty())
            ->map(fn (JawazGroup $group) => [
                'number' => $group->number,
                'name' => $group->name,
                'name_en' => $group->name_en,
                'trades' => $group->trades->map(fn ($trade) => [
                    'id' => $trade->id,
                    'name' => $trade->name,
                    'name_en' => $trade->name_en,
                    'prices' => [$trade->price_1, $trade->price_2, $trade->price_3],
                ])->values()->all(),
            ])
            ->values()
            ->all();

        $data = [
            'safaei' => [
                'rates' => $rates,
                'land_prices' => $land,
                'buildings' => $buildings,
                'balcony_price' => $s['safaei_balcony_price'],
                'districts' => collect($districts)
                    ->map(fn (array $zones, int $number) => ['number' => $number, 'zones' => $zones])
                    ->values()
                    ->all(),
            ],
            'jawaz' => [
                'small_shop_area' => $s['jawaz_small_area'],
                'small_shop_share' => round($s['jawaz_small_share'] / 100, 6),
                'groups' => $groups,
            ],
        ];

        $updated = collect([
            TariffSetting::query()->max('updated_at'),
            SafaeiZone::query()->max('updated_at'),
            JawazGroup::query()->max('updated_at'),
            \App\Models\JawazTrade::query()->max('updated_at'),
        ])->filter()->max();

        return [
            // Changes whenever any value changes, so the app knows to refresh.
            'version' => substr(sha1(json_encode($data, JSON_UNESCAPED_UNICODE) ?: ''), 0, 16),
            'updated_at' => $updated ? \Illuminate\Support\Carbon::parse($updated)->toIso8601String() : null,
        ] + $data;
    }
}
