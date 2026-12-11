<?php

/*
 * Tariff settings edited in the admin panel (page «نرخ‌نامه‌ها ← تنظیمات») and
 * sent to the mobile app by GET /api/tariffs. Values live in the
 * tariff_settings table; the defaults below are only used when a key is
 * missing there. Each value: [label key in the tariffs lang file, min, max, step].
 */

$price = [0, 100000000, 1];

return [
    // Seconds the /api/tariffs answer is kept on the server (cleared at once
    // whenever a tariff is saved in the admin panel).
    'cache_seconds' => (int) env('TARIFFS_CACHE_SECONDS', 3600),

    'building_types' => [
        'concrete_modern',
        'concrete_ordinary',
        'steel_modern',
        'steel_medium',
        'steel_ordinary',
        'semi_baked',
        'raw',
    ],

    'grades' => [1, 2, 3, 4, 5],

    // District numbers a safaei zone can belong to.
    'max_district' => 30,

    'settings' => [
        // Safaei rate of each use, in percent of the property value (0.3 = 0.3 % = × 0.003).
        'safaei_rate_residential' => ['tariffs.rate_residential', 0, 50, 0.0001],
        'safaei_rate_commercial' => ['tariffs.rate_commercial', 0, 50, 0.0001],
        'safaei_rate_government' => ['tariffs.rate_government', 0, 50, 0.0001],
        'safaei_rate_industrial' => ['tariffs.rate_industrial', 0, 50, 0.0001],

        // Land price per m² by grade.
        'safaei_land_residential_1' => ['tariffs.land_residential', ...$price],
        'safaei_land_residential_2' => ['tariffs.land_residential', ...$price],
        'safaei_land_residential_3' => ['tariffs.land_residential', ...$price],
        'safaei_land_residential_4' => ['tariffs.land_residential', ...$price],
        'safaei_land_residential_5' => ['tariffs.land_residential', ...$price],
        'safaei_land_commercial_1' => ['tariffs.land_commercial', ...$price],
        'safaei_land_commercial_2' => ['tariffs.land_commercial', ...$price],
        'safaei_land_commercial_3' => ['tariffs.land_commercial', ...$price],
        'safaei_land_commercial_4' => ['tariffs.land_commercial', ...$price],
        'safaei_land_commercial_5' => ['tariffs.land_commercial', ...$price],

        // Building price per m³ and usual floor height (m) of each type.
        'safaei_building_concrete_modern_price' => ['tariffs.building_price', ...$price],
        'safaei_building_concrete_modern_height' => ['tariffs.building_height', 2, 6, 0.01],
        'safaei_building_concrete_ordinary_price' => ['tariffs.building_price', ...$price],
        'safaei_building_concrete_ordinary_height' => ['tariffs.building_height', 2, 6, 0.01],
        'safaei_building_steel_modern_price' => ['tariffs.building_price', ...$price],
        'safaei_building_steel_modern_height' => ['tariffs.building_height', 2, 6, 0.01],
        'safaei_building_steel_medium_price' => ['tariffs.building_price', ...$price],
        'safaei_building_steel_medium_height' => ['tariffs.building_height', 2, 6, 0.01],
        'safaei_building_steel_ordinary_price' => ['tariffs.building_price', ...$price],
        'safaei_building_steel_ordinary_height' => ['tariffs.building_height', 2, 6, 0.01],
        'safaei_building_semi_baked_price' => ['tariffs.building_price', ...$price],
        'safaei_building_semi_baked_height' => ['tariffs.building_height', 2, 6, 0.01],
        'safaei_building_raw_price' => ['tariffs.building_price', ...$price],
        'safaei_building_raw_height' => ['tariffs.building_height', 2, 6, 0.01],

        // Balconies wider than 60 cm, per m³.
        'safaei_balcony_price' => ['tariffs.balcony_price', ...$price],

        // Trade licence: shops / booths smaller than this area (m²) pay this share (%).
        'jawaz_small_area' => ['tariffs.small_area', 0, 1000, 0.01],
        'jawaz_small_share' => ['tariffs.small_share', 0, 100, 0.01],
    ],
];
