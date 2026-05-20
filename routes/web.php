<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use Modules\Website\Http\Controllers\WebsiteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Core authentication and fallback routes.
|
*/

// Website public routes
Route::get('/', [WebsiteController::class, 'index'])->name('website.home');
Route::get('/galleries', [WebsiteController::class, 'galleries'])->name('website.galleries');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::view('/unauthorized', 'errors.403')->name('unauthorized');

// Pengawas routes
if (file_exists(__DIR__ . '/pengawas.php')) {
    require __DIR__ . '/pengawas.php';
}
