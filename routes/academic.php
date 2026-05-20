<?php

use Illuminate\Support\Facades\Route;
use Modules\Academic\Http\Controllers\Admin\AcademicYearController;

/*
|--------------------------------------------------------------------------
| Academic Routes
|--------------------------------------------------------------------------
|
| Routes for Academic Management.
|
*/

// NOTE: Academic routes are canonicalized in Modules/Academic/Routes/admin.php
// The module provider registers the full admin.academic.* route tree.
// To avoid duplicate registrations, this file now provides only a lightweight
// compatibility redirect for top-level access. Full CRUD is served by the module.

Route::middleware(['web', 'auth'])->group(function () {
    // Redirect top-level admin/academic to module-provided route name
    Route::get('admin/academic', fn () => redirect()->route('admin.academic.index'));
});
// Note: Enrollment and full academic CRUD are provided by Modules/Academic.
// This file intentionally keeps only a lightweight compatibility redirect to
// the module's canonical route tree to avoid duplicate registrations.