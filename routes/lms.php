<?php

use Illuminate\Support\Facades\Route;
use Modules\LMS\Http\Controllers\LmsModuleController;
use Modules\LMS\Http\Controllers\LearningProgressController;
use Modules\LMS\Http\Controllers\PortalController;

/*
|--------------------------------------------------------------------------
| LMS Routes
|--------------------------------------------------------------------------
|
| Routes for Learning Management System.
|
*/

// Admin LMS Routes
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin/lms')
    ->name('admin.lms.')
    ->group(function () {
        // LMS Dashboard
        Route::get('dashboard', fn() => view()->file(base_path('resources/views/admin/lms/dashboard.blade.php')))->name('dashboard');

        // Modules (CRUD)
        Route::get('modules', [LmsModuleController::class, 'index'])->name('modules.index');
        Route::get('modules/create', [LmsModuleController::class, 'create'])->name('modules.create');
        Route::post('modules', [LmsModuleController::class, 'store'])->name('modules.store');
        Route::get('modules/{id}/edit', [LmsModuleController::class, 'edit'])->name('modules.edit');
        Route::put('modules/{id}', [LmsModuleController::class, 'update'])->name('modules.update');
        Route::delete('modules/{id}', [LmsModuleController::class, 'destroy'])->name('modules.destroy');

        // LMS learning flow pages
        Route::get('materials', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Materi',
            'headline' => 'Materi LMS',
            'message' => 'Materi pembelajaran akan dikelola dari modul terkait.',
        ]))->name('materials.index');
        Route::get('assignments', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Tugas',
            'headline' => 'Tugas LMS',
            'message' => 'Pengelolaan tugas, pengumpulan, dan penilaian akan disatukan di sini.',
        ]))->name('assignments.index');
        Route::get('quizzes', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Quiz',
            'headline' => 'Quiz LMS',
            'message' => 'Quiz terhubung langsung ke modul dan progress siswa.',
        ]))->name('quizzes.index');
        Route::get('progress', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Progress',
            'headline' => 'Progress LMS',
            'message' => 'Pantau progress belajar per modul di sini.',
        ]))->name('progress.index');
        Route::get('grades', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Nilai',
            'headline' => 'Nilai LMS',
            'message' => 'Nilai akhir berasal dari tugas, quiz, dan penyelesaian modul.',
        ]))->name('grades.index');
        Route::get('certificates', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Sertifikat',
            'headline' => 'Sertifikat LMS',
            'message' => 'Sertifikat akan diterbitkan otomatis setelah modul selesai.',
        ]))->name('certificates.index');

        // Materials
        Route::get('materials', fn() => view()->file(base_path('resources/views/admin/lms/materials/index.blade.php')))->name('materials.index');

        // Videos
        Route::get('videos', fn() => view()->file(base_path('resources/views/admin/lms/videos/index.blade.php')))->name('videos.index');

        // Assignments
        Route::get('assignments', fn() => view()->file(base_path('resources/views/admin/lms/assignments/index.blade.php')))->name('assignments.index');

        // Quizzes
        Route::get('quizzes', fn() => view()->file(base_path('resources/views/admin/lms/quizzes/index.blade.php')))->name('quizzes.index');

        // Reflections
        Route::get('reflections', fn() => view()->file(base_path('resources/views/admin/lms/reflections/index.blade.php')))->name('reflections.index');

        // Progress
        Route::get('progress', [LearningProgressController::class, 'index'])->name('progress.index');

        // Grades
        Route::get('grades', fn() => view()->file(base_path('resources/views/admin/lms/grades/index.blade.php')))->name('grades.index');

        // Discussions
        Route::get('discussions', fn() => view()->file(base_path('resources/views/admin/lms/discussions/index.blade.php')))->name('discussions.index');
    });

    // Student LMS Routes
    Route::middleware(['auth','isSiswa'])
        ->prefix('lms')
        ->name('lms.')
        ->group(function () {
            Route::get('dashboard', [\Modules\LMS\Http\Controllers\StudentController::class, 'dashboard'])->name('student.dashboard');
            Route::get('modules', [\Modules\LMS\Http\Controllers\StudentController::class, 'modules'])->name('student.modules');
            Route::get('materials', [\Modules\LMS\Http\Controllers\StudentController::class, 'materials'])->name('student.materials');
            Route::get('assignments', [\Modules\LMS\Http\Controllers\StudentController::class, 'assignments'])->name('student.assignments');
            Route::get('quizzes', [\Modules\LMS\Http\Controllers\StudentController::class, 'quizzes'])->name('student.quizzes');
            Route::get('progress', [\Modules\LMS\Http\Controllers\StudentController::class, 'progress'])->name('student.progress');
            Route::get('grades', [\Modules\LMS\Http\Controllers\StudentController::class, 'grades'])->name('student.grades');
            Route::get('certificates', [\Modules\LMS\Http\Controllers\StudentController::class, 'certificates'])->name('student.certificates');
            Route::get('modules/{id}', [\Modules\LMS\Http\Controllers\StudentController::class, 'showModule'])->middleware('isEnrolled')->name('student.module.show');
            Route::post('modules/{id}/complete', [\Modules\LMS\Http\Controllers\StudentController::class, 'markComplete'])->middleware('isEnrolled')->name('student.module.complete');
            // Assignment submission
            Route::post('assignments/{id}/submit', [\Modules\LMS\Http\Controllers\AssignmentController::class, 'submit'])->middleware('isEnrolled')->name('student.assignment.submit');

            // Quiz submission
            Route::post('quizzes/{id}/submit', [\Modules\LMS\Http\Controllers\QuizController::class, 'submit'])->middleware('isEnrolled')->name('student.quiz.submit');
        });