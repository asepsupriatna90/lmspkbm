<?php

use Illuminate\Support\Facades\Route;
use Modules\Academic\Http\Controllers\Admin\AcademicYearController;

Route::prefix('admin/academic')->middleware(['web', 'auth', 'is_admin'])->group(function () {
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

    Route::get('semester', fn () => view('admin.academic.semesters.index'))->name('admin.academic.semester.index');
    Route::get('paket', fn () => view('admin.academic.pakets.index'))->name('admin.academic.paket.index');
    Route::get('kelas', fn () => view('admin.academic.classrooms.index'))->name('admin.academic.kelas.index');
    Route::get('mata-pelajaran', fn () => view('admin.academic.mapel.index'))->name('admin.academic.mapel.index');
    Route::get('jadwal', fn () => view('admin.academic.schedules.index'))->name('admin.academic.jadwal.index');
    Route::get('kalender-akademik', fn () => view('admin.academic.kalender.index'))->name('admin.academic.kalender.index');
});
