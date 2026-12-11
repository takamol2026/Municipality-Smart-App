<?php

use App\Http\Controllers\Api\TariffController;
use Illuminate\Support\Facades\Route;

Route::get('tariffs', [TariffController::class, 'index'])->name('api.tariffs.index');
