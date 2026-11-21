<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Models\HistoricalAttractionCategory;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class HistoricalAttractionCategorySeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = $this->categories();

        foreach ($categories as $index => $category) {
            $number = $index + 1;

            $this->upsert(HistoricalAttractionCategory::class, ['slug' => "historical-category-{$number}"], [
                'name' => $category['name'],
                'lang' => Language::Dari,
                'description' => $category['description'],
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        HistoricalAttractionCategory::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'historical-category-'.$number,
                range(1, count($categories))
            ))
            ->delete();
    }

    /**
     * @return list<array{name: string, description: string}>
     */
    private function categories(): array
    {
        return [
            [
                'name' => 'قلعه و ارگ',
                'description' => 'دژها و ارگ‌های تاریخی هرات، از جمله قلعه اختیارالدین.',
            ],
            [
                'name' => 'مسجد',
                'description' => 'مساجد تاریخی شهر هرات، از جمله مسجد جامع و مسجد خرقه مبارکه.',
            ],
            [
                'name' => 'مناره و مصلی',
                'description' => 'مجموعه مصلی و مناره‌های به‌جامانده از دوره تیموری در شمال شهر کهنه.',
            ],
            [
                'name' => 'آرامگاه و زیارت',
                'description' => 'مزار عالمان، شاعران و بانیان بناهای هرات، از گازرگاه تا چشت شریف.',
            ],
            [
                'name' => 'پل تاریخی',
                'description' => 'پل‌های کهن روی هریرود، از جمله پل مالان.',
            ],
            [
                'name' => 'بازار و شهر کهنه',
                'description' => 'هسته تاریخی شهر با چهار دروازه و بازار چهارسوق.',
            ],
        ];
    }
}
