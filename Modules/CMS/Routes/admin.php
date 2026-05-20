<?php

use Illuminate\Support\Facades\Route;
use Modules\CMS\Http\Controllers\Admin\GalleryController;

/**
 * CMS Module Admin Routes
 * 
 * Canonical routes for CMS module features.
 * All routes are namespaced under admin.cms.* for consistency.
 * 
 * Gallery is registered here via module's service provider.
 * Other CMS routes (posts, announcements, categories, pages, banners)
 * are registered in routes/admin.php for centralized admin route management.
 */

Route::middleware(['web', 'auth', 'role.admin'])->prefix('admin/cms')->name('admin.cms.')->group(function () {
    // Gallery resource routes (canonical admin.cms.gallery.*)
    Route::resource('gallery', GalleryController::class);
});