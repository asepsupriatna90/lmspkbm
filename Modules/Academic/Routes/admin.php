<?php

use Illuminate\Support\Facades\Route;
use Modules\Academic\Http\Controllers\Admin\AcademicYearController;
use Modules\Academic\Http\Controllers\Admin\SemesterController;
use Modules\Academic\Http\Controllers\Admin\PaketController;
use Modules\Academic\Http\Controllers\Admin\KelasController;
use Modules\Academic\Http\Controllers\Admin\StudentController;
use Modules\Academic\Http\Controllers\Admin\TutorController;
use Modules\Academic\Http\Controllers\Admin\SupervisorController;

Route::prefix('admin/academic')->middleware(['web', 'auth', 'role.admin'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.academic.tahun-ajaran.index'))->name('admin.academic.index');

    Route::get('tahun-ajaran', [AcademicYearController::class, 'index'])->name('admin.academic.tahun-ajaran.index');
    Route::get('tahun-ajaran/create', [AcademicYearController::class, 'create'])->name('admin.academic.tahun-ajaran.create');
    Route::post('tahun-ajaran', [AcademicYearController::class, 'store'])->name('admin.academic.tahun-ajaran.store');
    Route::get('tahun-ajaran/{id}/edit', [AcademicYearController::class, 'edit'])->name('admin.academic.tahun-ajaran.edit');
    Route::put('tahun-ajaran/{id}', [AcademicYearController::class, 'update'])->name('admin.academic.tahun-ajaran.update');
    Route::delete('tahun-ajaran/{id}', [AcademicYearController::class, 'destroy'])->name('admin.academic.tahun-ajaran.destroy');
    Route::get('tahun-ajaran/{id}', [AcademicYearController::class, 'show'])->name('admin.academic.tahun-ajaran.show');
    Route::patch('tahun-ajaran/{id}/activate', [AcademicYearController::class, 'activate'])->name('admin.academic.tahun-ajaran.activate');
    Route::patch('tahun-ajaran/{id}/archive', [AcademicYearController::class, 'archive'])->name('admin.academic.tahun-ajaran.archive');

    Route::get('semester', [SemesterController::class, 'index'])->name('admin.academic.semester.index');
    Route::get('semester/create', [SemesterController::class, 'create'])->name('admin.academic.semester.create');
    Route::post('semester', [SemesterController::class, 'store'])->name('admin.academic.semester.store');
    Route::get('semester/{semester}', [SemesterController::class, 'show'])->name('admin.academic.semester.show');
    Route::get('semester/{semester}/edit', [SemesterController::class, 'edit'])->name('admin.academic.semester.edit');
    Route::put('semester/{semester}', [SemesterController::class, 'update'])->name('admin.academic.semester.update');
    Route::delete('semester/{semester}', [SemesterController::class, 'destroy'])->name('admin.academic.semester.destroy');
    Route::patch('semester/{semester}/activate', [SemesterController::class, 'activate'])->name('admin.academic.semester.activate');
    Route::patch('semester/{semester}/archive', [SemesterController::class, 'archive'])->name('admin.academic.semester.archive');
    Route::get('paket', [PaketController::class, 'index'])->name('admin.academic.paket.index');
    Route::get('paket/create', [PaketController::class, 'create'])->name('admin.academic.paket.create');
    Route::post('paket', [PaketController::class, 'store'])->name('admin.academic.paket.store');
    Route::get('paket/{paket}', [PaketController::class, 'show'])->name('admin.academic.paket.show');
    Route::get('paket/{paket}/edit', [PaketController::class, 'edit'])->name('admin.academic.paket.edit');
    Route::put('paket/{paket}', [PaketController::class, 'update'])->name('admin.academic.paket.update');
    Route::delete('paket/{paket}', [PaketController::class, 'destroy'])->name('admin.academic.paket.destroy');
    Route::get('kelas', [KelasController::class, 'index'])->name('admin.academic.kelas.index');
    Route::get('kelas/create', [KelasController::class, 'create'])->name('admin.academic.kelas.create');
    Route::post('kelas', [KelasController::class, 'store'])->name('admin.academic.kelas.store');
    Route::get('kelas/{kelas}', [KelasController::class, 'show'])->name('admin.academic.kelas.show');
    Route::get('kelas/{kelas}/edit', [KelasController::class, 'edit'])->name('admin.academic.kelas.edit');
    Route::put('kelas/{kelas}', [KelasController::class, 'update'])->name('admin.academic.kelas.update');
    Route::get('kelas/{kelas}/assign-students', [KelasController::class, 'assignStudents'])->name('admin.academic.kelas.assign-students');
    Route::post('kelas/{kelas}/assign-students', [KelasController::class, 'updateStudents'])->name('admin.academic.kelas.update-students');
    Route::get('mata-pelajaran', fn () => redirect()->route('admin.subjects.index'))->name('admin.academic.mapel.index');
    Route::get('jadwal', fn () => redirect()->route('admin.schedules.index'))->name('admin.academic.jadwal.index');
    Route::get('kalender-akademik', fn () => redirect()->route('admin.academic-calendars.index'))->name('admin.academic.kalender.index');

    // User Management Routes
    Route::resource('students', StudentController::class)->names([
        'index' => 'admin.academic.students.index',
        'create' => 'admin.academic.students.create',
        'store' => 'admin.academic.students.store',
        'show' => 'admin.academic.students.show',
        'edit' => 'admin.academic.students.edit',
        'update' => 'admin.academic.students.update',
        'destroy' => 'admin.academic.students.destroy',
    ]);

    Route::resource('tutors', TutorController::class)->names([
        'index' => 'admin.academic.tutors.index',
        'create' => 'admin.academic.tutors.create',
        'store' => 'admin.academic.tutors.store',
        'show' => 'admin.academic.tutors.show',
        'edit' => 'admin.academic.tutors.edit',
        'update' => 'admin.academic.tutors.update',
        'destroy' => 'admin.academic.tutors.destroy',
    ]);

    Route::resource('supervisors', SupervisorController::class)->names([
        'index' => 'admin.academic.supervisors.index',
        'create' => 'admin.academic.supervisors.create',
        'store' => 'admin.academic.supervisors.store',
        'show' => 'admin.academic.supervisors.show',
        'edit' => 'admin.academic.supervisors.edit',
        'update' => 'admin.academic.supervisors.update',
        'destroy' => 'admin.academic.supervisors.destroy',
    ]);
});
