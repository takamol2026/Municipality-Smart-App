<?php

use App\Http\Controllers\Api\ParticipationController;
use Illuminate\Support\Facades\Route;

Route::post('participations', [ParticipationController::class, 'store'])->name('api.participations.store');
