<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\Siswa\DashboardController;
use Modules\LMS\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Siswa (Student) Routes
|--------------------------------------------------------------------------
|
| Routes for student panel. All routes require authentication and siswa role.
|
*/

Route::middleware(['auth', 'isSiswa'])->prefix('siswa')->name('siswa.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // LMS routes - TODO: Implement in Phase 4
    /*
    Route::prefix('lms')->name('lms.')->group(function () {
        Route::get('/', fn() => redirect()->route('siswa.lms.dashboard'))->name('index');
        Route::get('dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('modules', [StudentController::class, 'modules'])->name('modules');
        Route::get('materials', [StudentController::class, 'materials'])->name('materials');
        Route::get('assignments', [StudentController::class, 'assignments'])->name('assignments');
        Route::get('quizzes', [StudentController::class, 'quizzes'])->name('quizzes');
        Route::get('progress', [StudentController::class, 'progress'])->name('progress');
        Route::get('grades', [StudentController::class, 'grades'])->name('grades');
        Route::get('certificates', [StudentController::class, 'certificates'])->name('certificates');
        Route::get('modules/{id}', [StudentController::class, 'showModule'])->middleware('isEnrolled')->name('module.show');
        Route::post('modules/{id}/complete', [StudentController::class, 'markComplete'])->middleware('isEnrolled')->name('module.complete');
        Route::post('assignments/{id}/submit', [\Modules\LMS\Http\Controllers\AssignmentController::class, 'submit'])->middleware('isEnrolled')->name('assignment.submit');
        Route::post('quizzes/{id}/submit', [\Modules\LMS\Http\Controllers\QuizController::class, 'submit'])->middleware('isEnrolled')->name('quiz.submit');
    });
    */

    // TODO: Implement learning functionality in future phase
    // Route::prefix('learn')->name('learn.')->group(function () {
    //     Route::get('/modules', [LearningController::class, 'modules'])->name('modules');
    //     Route::get('/module/{module}', [LearningController::class, 'module'])->name('module');
    //     Route::get('/material/{material}', [LearningController::class, 'material'])->name('material');
    //     Route::get('/video/{video}', [LearningController::class, 'video'])->name('video');
    //     Route::post('/assignment/{assignment}/submit', [LearningController::class, 'submitAssignment'])->name('assignment.submit');
    //     Route::post('/quiz/{quiz}/submit', [LearningController::class, 'submitQuiz'])->name('quiz.submit');
    //     Route::post('/reflection/{reflection}/submit', [LearningController::class, 'submitReflection'])->name('reflection.submit');
    // });

    // TODO: Implement exam functionality in future phase
    // Route::prefix('exams')->name('exams.')->group(function () {
    //     Route::get('/', [ExamController::class, 'index'])->name('index');
    //     Route::get('/{exam}/start', [ExamController::class, 'start'])->name('start');
    //     Route::post('/{exam}/submit', [ExamController::class, 'submit'])->name('submit');
    //     Route::get('/{exam}/result', [ExamController::class, 'result'])->name('result');
    // });

    // TODO: Implement progress and certificates in future phase
    // Route::get('/progress', [ProgressController::class, 'index'])->name('progress');
    // Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates');

});