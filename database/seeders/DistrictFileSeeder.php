<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\DistrictFile;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class DistrictFileSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $districts = District::query()
            ->where('slug', 'like', 'district-%')
            ->orderBy('sort_order')
            ->get(['id', 'slug']);

        foreach ($districts as $district) {
            $this->upsert(DistrictFile::class, [
                'district_id' => $district->id,
                'location' => "districts/files/{$district->slug}.pdf",
            ], []);
        }

        DistrictFile::query()
            ->whereNotIn('district_id', $districts->pluck('id'))
            ->delete();
    }
}
