<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Models\RentalCategory;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class RentalCategorySeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = [
            ['زمین', 'زمین‌های ملکیت شاروالی هرات که به اجاره اعلام می‌شوند.'],
            ['دکان', 'دکان‌ها و حجره‌های ملکیت شاروالی در بازارها و جاده‌های شهر.'],
        ];

        foreach ($categories as $index => [$name, $description]) {
            $number = $index + 1;

            $this->upsert(RentalCategory::class, ['slug' => "rental-category-{$number}"], [
                'name' => $name,
                'lang' => Language::Dari,
                'description' => $description,
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        RentalCategory::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'rental-category-'.$number,
                range(1, count($categories))
            ))
            ->delete();
    }
}
