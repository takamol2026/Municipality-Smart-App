<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Models\MapCategory;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class MapCategorySeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = [
            ['اداره شاروالی', 'دفتر و شعبات شاروالی هرات.'],
            ['آثار تاریخی', 'بناهای تاریخی شناخته‌شده شهر هرات.'],
            ['بازار', 'بازارها و راسته‌های اصلی شهر.'],
            ['ساحه پروژه', 'سرک‌ها و ساحاتی که پروژه شاروالی در آن جریان دارد.'],
            ['دفتر دولتی', 'دفاتر و ادارات دولتی شهر هرات.'],
            ['شفاخانه', 'شفاخانه‌های درمانی شهر هرات.'],
            ['مکتب', 'مکاتب و لیسه‌های شهر هرات.'],
            ['جنگشن برق', 'موقعیت جنگشن‌ها و نقاط توزیع برق شهر هرات.'],
        ];

        foreach ($categories as $index => [$name, $description]) {
            $number = $index + 1;

            $this->upsert(MapCategory::class, ['slug' => "map-category-{$number}"], [
                'name' => $name,
                'lang' => Language::Dari,
                'description' => $description,
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        MapCategory::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'map-category-'.$number,
                range(1, count($categories))
            ))
            ->delete();
    }
}
