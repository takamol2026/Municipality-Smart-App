<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrganizationChartController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $charts = $this->view('vw_organization_charts')
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($charts, fn (object $chart) => [
            'id' => (int) $chart->id,
            'image_url' => $this->viewUrl($chart->image_url),
            'description' => $chart->description,
            'status' => $chart->status,
            'sort_order' => (int) $chart->sort_order,
        ]);
    }
}
