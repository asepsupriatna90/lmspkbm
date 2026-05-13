<?php

use Illuminate\Support\Facades\Route;
use Modules\Academic\Http\Controllers\Admin\AcademicYearController;

/*
|--------------------------------------------------------------------------
| Academic Routes
|--------------------------------------------------------------------------
|
| Routes for Academic Management.
|
*/

// NOTE: Academic routes are canonicalized in Modules/Academic/Routes/admin.php
// The module provider registers the full admin.academic.* route tree.
// To avoid duplicate registrations, this file now provides only a lightweight
// compatibility redirect for top-level access. Full CRUD is served by the module.

Route::middleware(['web', 'auth'])->group(function () {
    // Redirect top-level admin/academic to module-provided route name
    Route::get('admin/academic', fn () => redirect()->route('admin.academic.index'));
});

// Enrollment Routes (part of academic)
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin/enrollment')
    ->name('admin.enrollment.')
    ->group(function () {
        // Students
        Route::get('students', fn() => view()->file(base_path('resources/views/admin/enrollment/students/index.blade.php')))->name('students.index');

        // Tutors
        Route::get('tutors', fn() => view()->file(base_path('resources/views/admin/enrollment/tutors/index.blade.php')))->name('tutors.index');
    });