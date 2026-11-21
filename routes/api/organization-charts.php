<?php

use App\Http\Controllers\Api\OrganizationChartController;
use Illuminate\Support\Facades\Route;

Route::get('organization-charts', [OrganizationChartController::class, 'index'])->name('api.organization-charts.index');
