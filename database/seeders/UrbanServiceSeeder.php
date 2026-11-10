<?php

namespace Database\Seeders;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Models\UrbanService;
use App\Models\UrbanServiceCategory;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class UrbanServiceSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $categories = UrbanServiceCategory::query()
            ->where('slug', 'like', 'urban-category-%')
            ->orderBy('sort_order')
            ->get();

        $slugs = [];

        foreach ($categories as $index => $category) {
            $number = $index + 1;
            $slug = "urban-service-{$number}";
            $slugs[] = $slug;

            $this->upsert(UrbanService::class, ['slug' => $slug], [
                'urban_service_category_id' => $category->id,
                'name' => $category->name,
                'lang' => Language::Dari,
                'short_description' => $category->description,
                'description' => $category->description,
                'status' => RecordStatus::Active,
                'sort_order' => $number,
                'user_id' => $userId,
            ]);
        }

        UrbanService::query()
            ->where('slug', 'like', 'urban-service-%')
            ->when($slugs !== [], fn ($query) => $query->whereNotIn('slug', $slugs))
            ->delete();
    }
}
