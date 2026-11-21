<?php

namespace Database\Seeders;

use App\Enums\RecordStatus;
use App\Models\ProjectCategory;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class ProjectCategorySeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = [
            ['آسفالت و زیرسازی', 'آسفالت، کانکریت و زیرسازی سرک‌ها و کوچه‌های شهر هرات.'],
            ['کانال و پلچک', 'اعمار کانال دو طرف سرک و پلچک همراه با پروژه‌های سرک.'],
            ['آدرس‌دهی جاده‌ها', 'نصب لوحه آدرس در سرک‌ها، جاده‌های فرعی و بلوارهای نواحی شهر.'],
            ['چاه و آبیاری', 'حفر چاه و آبیاری بلوارها و ساحات سبز.'],
        ];

        foreach ($categories as $index => [$name, $description]) {
            $number = $index + 1;

            $this->upsert(ProjectCategory::class, ['slug' => "project-category-{$number}"], [
                'name' => $name,
                'description' => $description,
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        ProjectCategory::query()
            ->whereNotIn('slug', array_map(
                fn (int $number) => 'project-category-'.$number,
                range(1, count($categories))
            ))
            ->delete();
    }
}
