<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\SettingsController;
use Modules\Settings\Http\Controllers\ProfileController;
use Modules\Settings\Http\Controllers\UserRoleController;
use Modules\Settings\Http\Controllers\WebsiteSettingsController;
use Modules\Settings\Http\Controllers\LearningSettingsController;
use Modules\Settings\Http\Controllers\ExamSettingsController;
use Modules\Settings\Http\Controllers\IntegrationController;
use Modules\Settings\Http\Controllers\BackupController;
use Modules\Settings\Http\Controllers\SystemController;
use Modules\Settings\Http\Controllers\LicenseController;

Route::group([
    'prefix' => 'admin/settings',
    'middleware' => ['auth', 'role.admin'],
    'as' => 'settings.',
], function () {
    // Main settings dashboard
    Route::get('/', [SettingsController::class, 'index'])->name('index');

    // Profile settings
    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');

    // User & Role settings
    Route::get('users', [UserRoleController::class, 'index'])->name('users.index');
    Route::post('users/{user}/role', [UserRoleController::class, 'updateRole'])->name('users.updateRole');
    Route::post('users/{user}/toggle-active', [UserRoleController::class, 'toggleActive'])->name('users.toggleActive');
    Route::delete('users/{user}', [UserRoleController::class, 'destroy'])->name('users.destroy');

    // Website settings
    Route::get('website', [WebsiteSettingsController::class, 'index'])->name('website.index');
    Route::post('website', [WebsiteSettingsController::class, 'update'])->name('website.update');

    // Learning settings
    Route::get('learning', [LearningSettingsController::class, 'index'])->name('learning.index');
    Route::post('learning', [LearningSettingsController::class, 'update'])->name('learning.update');

    // Exam (CBT) settings
    Route::get('exam', [ExamSettingsController::class, 'index'])->name('exam.index');
    Route::post('exam', [ExamSettingsController::class, 'update'])->name('exam.update');

    // Integration settings
    Route::get('integration', [IntegrationController::class, 'index'])->name('integration.index');
    Route::post('integration', [IntegrationController::class, 'update'])->name('integration.update');

    // Backup & Restore
    Route::get('backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('backup/create', [BackupController::class, 'create'])->name('backup.create');
    Route::get('backup/{backup}/download', [BackupController::class, 'download'])->name('backup.download');
    Route::post('backup/{backup}/restore', [BackupController::class, 'restore'])->name('backup.restore');
    Route::delete('backup/{backup}', [BackupController::class, 'destroy'])->name('backup.destroy');

    // System settings
    Route::get('system', [SystemController::class, 'index'])->name('system.index');
    Route::post('system', [SystemController::class, 'update'])->name('system.update');
    Route::post('system/cache/clear', [SystemController::class, 'clearCache'])->name('system.clearCache');
    Route::post('system/logs/clear', [SystemController::class, 'clearLogs'])->name('system.clearLogs');

    // License management
    Route::get('license', [LicenseController::class, 'index'])->name('license.index');
    Route::post('license/upload', [LicenseController::class, 'upload'])->name('license.upload');
    Route::post('license/deactivate', [LicenseController::class, 'deactivate'])->name('license.deactivate');
});
