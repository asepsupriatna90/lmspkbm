<?php

use Illuminate\Support\Facades\Route;
use Modules\Academic\Http\Controllers\Admin\SubjectController;
use Modules\Academic\Http\Controllers\Admin\ScheduleController;
use Modules\Academic\Http\Controllers\Admin\AcademicCalendarController;

Route::middleware(['web', 'auth', 'role.admin'])
    ->prefix('admin/academic')
    ->name('admin.')
    ->group(function () {
        Route::resource('subjects', SubjectController::class);
    });

Route::middleware(['web', 'auth', 'role.admin'])
    ->prefix('admin/academic')
    ->name('admin.')
    ->group(function () {
        Route::resource('schedules', ScheduleController::class);
    });

Route::middleware(['web', 'auth', 'role.admin'])
    ->prefix('admin/academic')
    ->name('admin.')
    ->group(function () {
        Route::resource('academic-calendars', AcademicCalendarController::class);
    });
