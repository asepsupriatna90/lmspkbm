<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth','role.pengawas'])->prefix('pengawas')->name('pengawas.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Pengawas\DashboardController::class, 'index'])->name('dashboard');
});
