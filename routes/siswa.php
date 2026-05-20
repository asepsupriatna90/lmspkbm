<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\Siswa\DashboardController;
use Modules\CBT\Http\Controllers\StudentController as CbtStudentController;
use Modules\LMS\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Siswa (Student) Routes
|--------------------------------------------------------------------------
|
| Routes for student panel. All routes require authentication and siswa role.
|
*/

Route::middleware(['auth', 'role.siswa'])->prefix('siswa')->name('siswa.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('lms')->name('lms.')->middleware(['license.valid', 'plan.check:lms'])->group(function () {
        Route::get('/', fn () => redirect()->route('siswa.lms.modules'))->name('index');
        Route::get('modules', [StudentController::class, 'modules'])->name('modules');
        Route::get('materials', [StudentController::class, 'materials'])->name('materials');
        Route::get('assignments', [StudentController::class, 'assignments'])->name('assignments');
        Route::get('quizzes', [StudentController::class, 'quizzes'])->name('quizzes');
        Route::get('progress', [StudentController::class, 'progress'])->name('progress');
        Route::get('grades', [StudentController::class, 'grades'])->name('grades');
        Route::get('certificates', [StudentController::class, 'certificates'])->name('certificates');
    });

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

    // CBT - Computer Based Test
    Route::get('cbt', [CbtStudentController::class, 'index'])
        ->middleware(['license.valid', 'plan.check:cbt'])
        ->name('cbt.index');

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