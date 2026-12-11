<?php

use App\Http\Controllers\Api\ParticipationController;
use Illuminate\Support\Facades\Route;

Route::post('participations', [ParticipationController::class, 'store'])->middleware('throttle:submissions')->name('api.participations.store');
