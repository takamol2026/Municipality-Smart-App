<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Models\MapCategory;
use App\Models\MapLocation;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;
use RuntimeException;

class MapLocationSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = MapCategory::query()
            ->where('slug', 'like', 'map-category-%')
            ->pluck('id', 'slug');

        $locations = $this->locations();

        foreach ($locations as $index => $location) {
            $number = $index + 1;
            $categoryId = $categories[$location['category']] ?? null;

            if (! $categoryId) {
                throw new RuntimeException('ابتدا MapCategorySeeder را اجرا کنید.');
            }

            $this->upsert(MapLocation::class, ['slug' => "map-location-{$number}"], [
                'map_category_id' => $categoryId,
                'name' => $location['name'],
                'lang' => Language::Dari,
                'description' => $location['description'],
                'address' => $location['address'],
                'latitude' => $location['latitude'],
                'longitude' => $location['longitude'],
                'phone' => $location['phone'],
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        MapLocation::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'map-location-'.$number,
                range(1, count($locations))
            ))
            ->delete();
    }

    /**
     * @return list<array{category: string, name: string, description: string, address: string, latitude: ?string, longitude: ?string, phone: ?string}>
     */
    private function locations(): array
    {
        return [
            [
                'category' => 'map-category-1',
                'name' => 'شاروالی هرات',
                'description' => 'دفتر شاروالی هرات در شهر نو، ناحیه پنجم. تلفن نشرشده این اداره ۰۴۰۲۲۲۳۱۶۹ است.',
                'address' => 'شهر نو، ناحیه پنجم، شهر هرات',
                'latitude' => '34.35600000',
                'longitude' => '62.20300000',
                'phone' => '0402223169',
            ],
            [
                'category' => 'map-category-2',
                'name' => 'ارگ هرات',
                'description' => 'قلعه اختیارالدین در مرکز شهر کهنه، نزدیک پای حصار.',
                'address' => 'پای حصار، شهر کهنه هرات',
                'latitude' => '34.34583000',
                'longitude' => '62.18861000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-2',
                'name' => 'مسجد جامع هرات',
                'description' => 'مسجد جامع شهر کهنه در خیابان شرافت.',
                'address' => 'خیابان شرافت، شهر کهنه هرات',
                'latitude' => '34.34306000',
                'longitude' => '62.19583000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-2',
                'name' => 'مجموعه مصلی',
                'description' => 'آرامگاه گوهرشاد و مناره‌های دوره تیموری در شمال شهر کهنه.',
                'address' => 'شمال شهر کهنه، شهر هرات',
                'latitude' => '34.35917000',
                'longitude' => '62.18611000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-2',
                'name' => 'گازرگاه',
                'description' => 'آرامگاه خواجه عبدالله انصاری در شمال‌شرق شهر.',
                'address' => 'قریه گازرگاه، شمال‌شرق شهر هرات',
                'latitude' => '34.37360000',
                'longitude' => '62.23940000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-3',
                'name' => 'بازار چهارسوق',
                'description' => 'بازار سرپوشیده شهر کهنه، نزدیک ارگ و مسجد جامع.',
                'address' => 'بازار شهر کهنه، مرکز شهر هرات',
                'latitude' => '34.34420000',
                'longitude' => '62.19300000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-3',
                'name' => 'بازار شیدایی',
                'description' => 'بازار شیدایی در ناحیه پانزدهم، انتهای سرک کاریزک.',
                'address' => 'ناحیه پانزدهم، شهر هرات',
                'latitude' => '34.39200000',
                'longitude' => '62.23600000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-4',
                'name' => 'سرک کاریزک',
                'description' => 'مسیر آسفالت لین شمال از کاریزک تا بازار شیدایی در ناحیه پانزدهم.',
                'address' => 'ناحیه پانزدهم، سرک کاریزک',
                'latitude' => '34.38500000',
                'longitude' => '62.22800000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-4',
                'name' => 'سرک دارالایتام',
                'description' => 'سرک دارالایتام در ناحیه هشتم، محل پروژه آسفالت و کانال.',
                'address' => 'ناحیه هشتم، سرک دارالایتام',
                'latitude' => '34.36200000',
                'longitude' => '62.18600000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-4',
                'name' => 'سرک پل رنگینه',
                'description' => 'بلوار سرک پل رنگینه تا جکان در ناحیه ششم، محل پروژه چاه و آبیاری.',
                'address' => 'ناحیه ششم، سرک پل رنگینه',
                'latitude' => '34.34900000',
                'longitude' => '62.22200000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-5',
                'name' => 'مقام ولایت هرات',
                'description' => 'دفتر مقام ولایت هرات در جاده ولایت، شهر نو.',
                'address' => 'جاده ولایت، شهر نو، شهر هرات',
                'latitude' => '34.34820000',
                'longitude' => '62.19980000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-5',
                'name' => 'ریاست عدلیه هرات',
                'description' => 'اداره عدلیه هرات در نزدیکی جاده ولایت، ناحیه پنجم.',
                'address' => 'جاده ولایت، ناحیه پنجم، شهر هرات',
                'latitude' => '34.34650000',
                'longitude' => '62.19720000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-6',
                'name' => 'شفاخانه حوزوی هرات',
                'description' => 'شفاخانه مرکزی حوزوی هرات برای خدمات درمانی عمومی.',
                'address' => 'جاده باغ آزادی، شهر هرات',
                'latitude' => '34.34260000',
                'longitude' => '62.21940000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-6',
                'name' => 'شفاخانه حوزوی مادر و طفل هرات',
                'description' => 'شفاخانه تخصصی مادر و طفل در ناحیه دوازدهم شهر هرات.',
                'address' => 'ناحیه دوازدهم، شهر هرات',
                'latitude' => '34.36180000',
                'longitude' => '62.21420000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-7',
                'name' => 'لیسه سلطان هرات',
                'description' => 'لیسه سلطان در نزدیکی مرکز شهر کهنه.',
                'address' => 'شهر کهنه، شهر هرات',
                'latitude' => '34.34680000',
                'longitude' => '62.19150000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-7',
                'name' => 'لیسه جامی هرات',
                'description' => 'لیسه جامی در ناحیه دهم، شمال شهر هرات.',
                'address' => 'ناحیه دهم، شهر هرات',
                'latitude' => '34.36840000',
                'longitude' => '62.20760000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-8',
                'name' => 'جنگشن برق فلکه شهدا',
                'description' => 'موقعیت جنگشن توزیع برق در فلکه شهدا.',
                'address' => 'فلکه شهدا، شهر هرات',
                'latitude' => '34.35380000',
                'longitude' => '62.20480000',
                'phone' => null,
            ],
            [
                'category' => 'map-category-8',
                'name' => 'جنگشن برق چهارراهی انجیل',
                'description' => 'موقعیت جنگشن برق در چهارراهی انجیل، شمال شهر هرات.',
                'address' => 'چهارراهی انجیل، شهر هرات',
                'latitude' => '34.37420000',
                'longitude' => '62.18840000',
                'phone' => null,
            ],
        ];
    }
}
