<?php

use Illuminate\Support\Facades\Route;
use Modules\License\Http\Controllers\LicenseController;

Route::prefix('license')->name('license.')->group(function () {
    Route::get('/health', function () {
        return response()->json([
            'module' => 'License',
            'status' => 'ok',
        ]);
    })->name('health');

    Route::get('/upgrade', [LicenseController::class, 'upgrade'])->name('upgrade');
    Route::post('/activate', [LicenseController::class, 'activate'])->name('activate')->middleware(['auth', 'role.admin']);
});