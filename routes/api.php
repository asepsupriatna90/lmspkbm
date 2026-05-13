<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Academic\Http\Controllers\Api\AcademicYearApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Academic API
Route::prefix('academic')->group(function () {
    Route::get('academic-years', [AcademicYearApiController::class, 'index']);
    Route::get('academic-years/active', [AcademicYearApiController::class, 'active']);
    Route::get('academic-years/{id}', [AcademicYearApiController::class, 'show']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
