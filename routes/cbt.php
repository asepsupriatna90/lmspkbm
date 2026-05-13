<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CBT Routes
|--------------------------------------------------------------------------
|
| Routes for Computer Based Test.
|
*/

// Admin CBT Routes
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin/cbt')
    ->name('admin.cbt.')
    ->group(function () {
        // CBT Dashboard
        Route::get('dashboard', fn() => view()->file(base_path('resources/views/admin/cbt/dashboard.blade.php')))->name('dashboard');

        // Exams
        Route::get('exams', fn() => view()->file(base_path('resources/views/admin/cbt/exams/index.blade.php')))->name('exams.index');

        // Question Banks
        Route::get('question-banks', fn() => view()->file(base_path('resources/views/admin/cbt/question-banks/index.blade.php')))->name('question-banks.index');

        // Tokens
        Route::get('tokens', fn() => view()->file(base_path('resources/views/admin/cbt/tokens/index.blade.php')))->name('tokens.index');

        // Results
        Route::get('results', fn() => view()->file(base_path('resources/views/admin/cbt/results/index.blade.php')))->name('results.index');

        // Settings
        Route::get('settings', fn() => view()->file(base_path('resources/views/admin/cbt/settings.blade.php')))->name('settings');
    });