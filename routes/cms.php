<?php

use Illuminate\Support\Facades\Route;
use Modules\CMS\Http\Controllers\PostController;
use Modules\CMS\Http\Controllers\AnnouncementController;
use Modules\CMS\Http\Controllers\PostCategoryController;
use Modules\CMS\Http\Controllers\PublicController;

/*
|--------------------------------------------------------------------------
| CMS Routes
|--------------------------------------------------------------------------
|
| Routes for Content Management System.
|
*/

// Admin CMS Routes
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin/cms')
    ->name('admin.cms.')
    ->group(function () {
        // CMS Dashboard
        Route::get('dashboard', fn() => view()->file(base_path('resources/views/admin/cms/dashboard.blade.php')))->name('dashboard');

        // Articles/Posts
        Route::resource('posts', PostController::class);

        // Announcements
        Route::resource('announcements', AnnouncementController::class);
        Route::post('announcements/{announcement}/publish', [AnnouncementController::class, 'publish'])->name('announcements.publish');

        // Categories
        Route::resource('categories', PostCategoryController::class)->except(['show']);

        // Pages
        Route::get('pages', fn() => view()->file(base_path('resources/views/admin/cms/pages/index.blade.php')))->name('pages.index');

        // Banners
        Route::get('banners', fn() => view()->file(base_path('resources/views/admin/cms/banners/index.blade.php')))->name('banners.index');

        // Gallery
        Route::get('gallery', fn() => view()->file(base_path('resources/views/admin/cms/gallery/index.blade.php')))->name('gallery.index');

        // Videos
        Route::get('videos', fn() => view()->file(base_path('resources/views/admin/cms/videos.blade.php')))->name('videos');

        // Files
        Route::get('files', fn() => view()->file(base_path('resources/views/admin/cms/files.blade.php')))->name('files');

        // Ads
        Route::get('ads', fn() => view()->file(base_path('resources/views/admin/cms/ads.blade.php')))->name('ads');

        // Polls
        Route::get('polls', fn() => view()->file(base_path('resources/views/admin/cms/polls.blade.php')))->name('polls');

        // Homepage
        Route::get('homepage', fn() => view()->file(base_path('resources/views/admin/cms/homepage/index.blade.php')))->name('homepage');

        // Menus
        Route::get('menus', fn() => view()->file(base_path('resources/views/admin/cms/menus/index.blade.php')))->name('menus.index');

        // Theme
        Route::get('theme', fn() => view()->file(base_path('resources/views/admin/cms/theme.blade.php')))->name('theme');

        // Settings
        Route::get('settings', fn() => view()->file(base_path('resources/views/admin/cms/settings.blade.php')))->name('settings');

        // Contact
        Route::get('contact', fn() => view()->file(base_path('resources/views/admin/cms/contact.blade.php')))->name('contact');

        // Email
        Route::get('email', fn() => view()->file(base_path('resources/views/admin/cms/email.blade.php')))->name('email');
    });

// Public CMS routes
Route::get('articles', [PublicController::class, 'articlesIndex'])->name('articles.index');
Route::get('articles/{slug}', [PublicController::class, 'articleShow'])->name('articles.show');
Route::get('announcements', [PublicController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('announcements/{id}', [PublicController::class, 'announcementShow'])->name('announcements.show');