<?php

use App\Http\Controllers\Api\PlanningAreaController;
use Illuminate\Support\Facades\Route;

Route::get('planning-areas', [PlanningAreaController::class, 'index'])->name('api.planning-areas.index');
Route::get('planning-areas/photos/{photo}/{size}', [PlanningAreaController::class, 'preview'])
    ->whereNumber('photo')->whereIn('size', ['thumb', 'large'])->name('api.planning-areas.photos.preview');
Route::get('planning-areas/{district}', [PlanningAreaController::class, 'show'])->whereNumber('district')->name('api.planning-areas.show');
Route::get('planning-areas/{district}/passages/{passage}', [PlanningAreaController::class, 'passage'])
    ->whereNumber('district')->whereNumber('passage')->name('api.planning-areas.passages.show');
