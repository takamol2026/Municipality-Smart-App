<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\Tariffs;
use Illuminate\Http\JsonResponse;

/**
 * GET /api/tariffs — every tariff of the mobile app's calculators in one
 * answer (safaei rates, land prices, building prices, zones; trade-licence
 * groups and trades). Edited in the admin panel under «نرخ‌نامه‌ها»; the app
 * keeps the last answer for offline use and falls back to its built-in copy
 * of the documents when it has never reached the server.
 */
class TariffController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Tariffs::payload()]);
    }
}
