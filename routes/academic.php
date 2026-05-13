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

// Admin Academic Routes - Tahun Ajaran (Phase 1)
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin/academic')
    ->name('admin.academic.')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.academic.tahun-ajaran.index'))->name('index');

        // Tahun Ajaran CRUD (Phase 1)
        Route::get('tahun-ajaran', [AcademicYearController::class, 'index'])->name('tahun-ajaran.index');
        Route::get('tahun-ajaran/create', [AcademicYearController::class, 'create'])->name('tahun-ajaran.create');
        Route::post('tahun-ajaran', [AcademicYearController::class, 'store'])->name('tahun-ajaran.store');
        Route::get('tahun-ajaran/{id}/edit', [AcademicYearController::class, 'edit'])->name('tahun-ajaran.edit');
        Route::get('tahun-ajaran/{id}', [AcademicYearController::class, 'show'])->name('tahun-ajaran.show');
        Route::put('tahun-ajaran/{id}', [AcademicYearController::class, 'update'])->name('tahun-ajaran.update');
        Route::delete('tahun-ajaran/{id}', [AcademicYearController::class, 'destroy'])->name('tahun-ajaran.destroy');
        Route::patch('tahun-ajaran/{id}/activate', [AcademicYearController::class, 'activate'])->name('tahun-ajaran.activate');
        Route::patch('tahun-ajaran/{id}/archive', [AcademicYearController::class, 'archive'])->name('tahun-ajaran.archive');

        Route::get('semester', fn () => view('admin.academic.semesters.index'))->name('semester.index');
        Route::get('paket', fn () => view('admin.academic.pakets.index'))->name('paket.index');
        Route::get('kelas', fn () => view('admin.academic.classrooms.index'))->name('kelas.index');
        Route::get('mata-pelajaran', fn () => view('admin.academic.mapel.index'))->name('mapel.index');
        Route::get('jadwal', fn () => view('admin.academic.schedules.index'))->name('jadwal.index');
        Route::get('kalender-akademik', fn () => view('admin.academic.kalender.index'))->name('kalender.index');

        // TODO: Implement Phase 2 features in future iterations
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