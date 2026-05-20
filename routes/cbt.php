<?php

use Illuminate\Support\Facades\Route;
use Modules\CBT\Http\Controllers\DashboardController;
use Modules\CBT\Http\Controllers\ExamController;
use Modules\CBT\Http\Controllers\ExamResultController;
use Modules\CBT\Http\Controllers\ExamSessionController;
use Modules\CBT\Http\Controllers\QuestionBankController;

/*
|--------------------------------------------------------------------------
| CBT Routes
|--------------------------------------------------------------------------
|
| Routes for Computer Based Test.
|
*/

// Admin CBT Routes
Route::middleware(['auth', 'role.admin', 'license.valid', 'plan.check:cbt'])
    ->prefix('admin/cbt')
    ->name('admin.cbt.')
    ->group(function () {
        // CBT Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Exams
        Route::get('exams', [ExamController::class, 'index'])->name('exams.index');

        // Question Banks
        Route::get('question-banks', [QuestionBankController::class, 'index'])->name('question-banks.index');

        // Tokens
        Route::get('tokens', [ExamSessionController::class, 'index'])->name('tokens.index');

        // Results
        Route::get('results', [ExamResultController::class, 'index'])->name('results.index');

        // Settings
        Route::get('settings', fn() => view()->file(base_path('resources/views/admin/cbt/settings.blade.php')))->name('settings');
    });

// Student-facing CBT API (autosave + submit)
Route::middleware(['auth', 'role.siswa', 'license.valid', 'plan.check:cbt'])
    ->prefix('cbt')
    ->name('cbt.')
    ->group(function () {
        Route::post('attempts/{attempt}/autosave', [\Modules\CBT\Http\Controllers\Api\ExamAttemptController::class, 'autoSave'])
            ->middleware('throttle:cbt-autosave')
            ->name('attempts.autosave');
        Route::post('attempts/{attempt}/submit', [\Modules\CBT\Http\Controllers\Api\ExamAttemptController::class, 'submit'])
            ->middleware('throttle:cbt-submit')
            ->name('attempts.submit');
        Route::get('attempts/{attempt}/remaining-time', [\Modules\CBT\Http\Controllers\Api\ExamAttemptController::class, 'getRemainingTime'])
            ->name('attempts.remaining-time');
        Route::get('attempts/{attempt}/status', [\Modules\CBT\Http\Controllers\Api\ExamAttemptController::class, 'status'])
            ->name('attempts.status');
    });