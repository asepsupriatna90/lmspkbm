<?php

use Illuminate\Support\Facades\Route;

Route::prefix('settings')->name('settings.api.')->middleware(['api', 'auth'])->group(function () {
    Route::get('/health', function () {
        return response()->json([
            'module' => 'Settings',
            'status' => 'ok',
        ]);
    })->name('health');
});
