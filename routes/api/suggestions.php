<?php

use App\Http\Controllers\Api\SuggestionController;
use Illuminate\Support\Facades\Route;

Route::post('suggestions', [SuggestionController::class, 'store'])->middleware('throttle:submissions')->name('api.suggestions.store');
