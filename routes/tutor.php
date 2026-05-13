<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\Tutor\DashboardController;
use Modules\LMS\Http\Controllers\StudentController as TutorLmsController;
use Modules\LMS\Http\Controllers\Tutor\AssignmentController as TutorAssignmentController;

/*
|--------------------------------------------------------------------------
| Tutor Routes
|--------------------------------------------------------------------------
|
| Routes for tutor panel. All routes require authentication and tutor role.
|
*/

Route::middleware(['auth', 'isTutor'])->prefix('tutor')->name('tutor.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // LMS routes - TODO: Implement in Phase 4
    /*
    Route::prefix('lms')->name('lms.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('modules', [TutorLmsController::class, 'modules'])->name('modules');
        Route::get('materials', [TutorLmsController::class, 'materials'])->name('materials');
        Route::get('assignments', [TutorAssignmentController::class, 'index'])->name('assignments');
        Route::get('assignments/{id}/submissions', [TutorAssignmentController::class, 'submissions'])->name('assignments.submissions');
        Route::post('assignments/submissions/{submission}/grade', [TutorAssignmentController::class, 'grade'])->name('assignments.submissions.grade');
        Route::get('quizzes', [TutorLmsController::class, 'quizzes'])->name('quizzes');
        Route::get('progress', [TutorLmsController::class, 'progress'])->name('progress');
        Route::get('grades', [TutorLmsController::class, 'grades'])->name('grades');
        Route::get('certificates', [TutorLmsController::class, 'certificates'])->name('certificates');
    });
    */

    // TODO: Implement classroom management in future phase
    // Route::resource('classrooms', ClassroomController::class);

    // TODO: Implement assessment in future phase
    // Route::prefix('assessment')->name('assessment.')->group(function () {
    //     Route::get('/pending', [AssessmentController::class, 'pending'])->name('pending');
    //     Route::post('/grade/{assignment}', [AssessmentController::class, 'grade'])->name('grade');
    // });

});