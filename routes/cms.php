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

// NOTE: Admin CMS routes are provided by the CMS module (admin.cms.*).
// This file keeps only the public CMS-facing routes and delegates admin routes
// to the module's route files to avoid duplicate route name registrations.

// Public CMS routes
Route::get('articles', [PublicController::class, 'articlesIndex'])->name('articles.index');
Route::get('articles/{slug}', [PublicController::class, 'articleShow'])->name('articles.show');
Route::get('announcements', [PublicController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('announcements/{id}', [PublicController::class, 'announcementShow'])->name('announcements.show');