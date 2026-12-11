<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * GET /api/latest — the newest active records of every section the mobile
 * app shows, newest first (by id, not by sort_order).
 *
 * The app asks for this every 30 seconds while it is open (the server can
 * change that with meta.poll_seconds, config/mobile.php), to ring and show
 * a notification for records added in the admin panel. One small request
 * instead of nine list requests; the answer is cached for 5 seconds, so any
 * number of open phones costs about one database round every 5 seconds, and
 * PublicApiCache lets a CDN answer most requests without reaching PHP.
 */
class LatestController extends ApiController
{
    /** type for the app => [database view, title column, has a lang column] */
    private const SECTIONS = [
        'announcement' => ['vw_announcements', 'title', true],
        'project' => ['vw_projects', 'title', false],
        'urban_service' => ['vw_urban_services', 'name', true],
        'attraction' => ['vw_historical_attractions', 'name', true],
        'scholar' => ['vw_scholars', 'name', true],
        'district' => ['vw_districts', 'name', true],
        'rental' => ['vw_rentals', 'name', true],
        'map_location' => ['vw_map_locations', 'name', true],
        'license' => ['vw_license_online_services', 'name', true],
    ];

    private const PER_SECTION = 10;

    public function index(): JsonResponse
    {
        $data = Cache::remember('api_latest_records', now()->addSeconds(5), function () {
            $sections = [];
            foreach (self::SECTIONS as $type => [$view, $titleColumn, $hasLang]) {
                $columns = ['id', $titleColumn];
                if ($hasLang) {
                    $columns[] = 'lang';
                }

                $sections[$type] = $this->view($view)
                    ->orderByDesc('id')
                    ->limit(self::PER_SECTION)
                    ->get($columns)
                    ->map(fn (object $row) => [
                        'id' => (int) $row->id,
                        'title' => (string) ($row->{$titleColumn} ?? ''),
                        'lang' => $hasLang ? (string) ($row->lang ?? 'all') : 'all',
                    ])
                    ->values()
                    ->all();
            }

            return $sections;
        });

        return response()->json([
            'data' => $data,
            // How often the app checks again (seconds) — see config/mobile.php.
            'meta' => ['poll_seconds' => max(15, (int) config('mobile.poll_seconds', 30))],
        ]);
    }
}
