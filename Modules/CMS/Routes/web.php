<?php

use Illuminate\Support\Facades\Route;
use Modules\CMS\Http\Controllers\PublicController;

Route::middleware('web')->group(function () {
    // Route::get('/', [PublicController::class, 'home'])->name('website.home'); // Commented out to use Website module
    Route::redirect('/home', '/')->name('home');

    Route::get('/program', [PublicController::class, 'program'])->name('website.program');
    Route::redirect('/features', '/#features')->name('website.features');
    Route::get('/articles', [PublicController::class, 'articlesIndex'])->name('website.articles');
    Route::get('/articles/{slug}', [PublicController::class, 'articleShow'])->name('website.article.show');
    Route::get('/announcements', [PublicController::class, 'announcementsIndex'])->name('website.announcements');
    Route::get('/announcements/{id}', [PublicController::class, 'announcementShow'])->name('website.announcement.show');
    Route::get('/gallery', [PublicController::class, 'gallery'])->name('website.gallery');
    Route::get('/about', [PublicController::class, 'about'])->name('website.about');
    Route::get('/contact', [PublicController::class, 'contact'])->name('website.contact');
});
