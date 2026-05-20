<?php

use Illuminate\Support\Facades\Route;
use Modules\Installation\Http\Controllers\WizardController;

Route::middleware(['web'])->group(function () {
    Route::get('install', [WizardController::class, 'show'])
        ->name('installation.wizard');

    Route::post('install', [WizardController::class, 'store'])
        ->name('installation.wizard.store');
});
