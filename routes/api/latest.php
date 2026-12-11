<?php

use App\Http\Controllers\Api\LatestController;
use Illuminate\Support\Facades\Route;

Route::get('latest', [LatestController::class, 'index'])->name('api.latest.index');
