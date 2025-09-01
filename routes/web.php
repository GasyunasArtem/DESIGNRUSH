<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProviderController;

Route::middleware(['throttle.custom:60,1'])->group(function () {
    Route::get('/', [ProviderController::class, 'index'])->name('providers.index');
    Route::get('/providers', [ProviderController::class, 'index'])->name('providers.list');
    Route::get('/providers/{provider}', [ProviderController::class, 'show'])->name('providers.show');
});
