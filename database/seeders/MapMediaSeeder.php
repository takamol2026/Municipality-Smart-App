<?php

namespace Database\Seeders;

use App\Models\MapLocation;
use App\Models\MapMedia;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class MapMediaSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $locations = MapLocation::query()
            ->where('slug', 'like', 'map-location-%')
            ->orderBy('sort_order')
            ->get(['id', 'slug']);

        foreach ($locations as $location) {
            $this->upsert(MapMedia::class, [
                'map_location_id' => $location->id,
                'location' => "map/media/{$location->slug}.pdf",
            ], [
                'type' => 'document',
                'user_id' => $userId,
            ]);
        }

        $paths = $locations->map(fn (MapLocation $location) => "map/media/{$location->slug}.pdf");

        MapMedia::query()
            ->where(function ($query) use ($locations, $paths) {
                $query->whereNotIn('map_location_id', $locations->pluck('id'))
                    ->orWhereNotIn('location', $paths);
            })
            ->delete();
    }
}
