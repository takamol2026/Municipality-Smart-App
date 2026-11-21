<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Models\AnnouncementCategory;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class AnnouncementCategorySeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = [
            'اخبار پروژه‌ها',
            'داوطلبی',
            'اطلاعیه شهروندان',
            'اجاره و املاک',
        ];

        foreach ($categories as $index => $name) {
            $number = $index + 1;

            $this->upsert(AnnouncementCategory::class, ['slug' => "announcement-category-{$number}"], [
                'name' => $name,
                'lang' => Language::Dari,
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        AnnouncementCategory::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'announcement-category-'.$number,
                range(1, count($categories))
            ))
            ->delete();
    }
}
