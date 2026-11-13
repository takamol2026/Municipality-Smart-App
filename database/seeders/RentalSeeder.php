<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Enums\RentalGrade;
use App\Models\Rental;
use App\Models\RentalCategory;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;
use RuntimeException;

class RentalSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = RentalCategory::query()
            ->where('slug', 'like', 'rental-category-%')
            ->pluck('id', 'slug');

        $rentals = $this->rentals();

        foreach ($rentals as $index => $rental) {
            $number = $index + 1;
            $categoryId = $categories[$rental['category']] ?? null;

            if (! $categoryId) {
                throw new RuntimeException('ابتدا RentalCategorySeeder را اجرا کنید.');
            }

            $this->upsert(Rental::class, ['slug' => "rental-{$number}"], [
                'rental_category_id' => $categoryId,
                'name' => $rental['name'],
                'lang' => Language::Dari,
                'description' => $rental['description'],
                'address' => $rental['address'],
                'type' => RentalGrade::Normal,
                'latitude' => $rental['latitude'],
                'longitude' => $rental['longitude'],
                'rental_price' => null,
                'rental_period' => null,
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        Rental::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'rental-'.$number,
                range(1, count($rentals))
            ))
            ->delete();
    }

    /**
     * موارد اجاره‌ای که شاروالی هرات اعلان کرده است. کرایه در اعلان ذکر نشده است.
     *
     * @return list<array{category: string, name: string, description: string, address: string, latitude: ?string, longitude: ?string}>
     */
    private function rentals(): array
    {
        return [
            [
                'category' => 'rental-category-1',
                'name' => 'زمین غرب بند پاشدان',
                'description' => 'حدود ۱۲۰۴.۹ جریب زمین ملکیت شاروالی هرات در غرب بند پاشدان که در قوس ۱۴۰۴ برای اجاره به داوطلبی گذاشته شد.',
                'address' => 'غرب بند پاشدان، ولایت هرات',
                'latitude' => null,
                'longitude' => null,
            ],
            [
                'category' => 'rental-category-2',
                'name' => 'دکان جاده جنوبی مسجد جامع',
                'description' => 'یک دربند دکان، طبق دوم، بلاک ۹، شماره ۱۴، در جاده جنوبی مسجد جامع شریف. اعلان اجاره آن در حمل ۱۴۰۵ نشر شده است.',
                'address' => 'جاده جنوبی مسجد جامع شریف، شهر کهنه هرات',
                'latitude' => '34.34280000',
                'longitude' => '62.19550000',
            ],
        ];
    }
}
