
<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\Admin\DashboardController;
use Modules\CMS\Http\Controllers\AnnouncementController;
use Modules\CMS\Http\Controllers\PostCategoryController;
use Modules\CMS\Http\Controllers\PostController;
use Modules\CMS\Http\Controllers\Admin\PageController;
use Modules\CMS\Http\Controllers\Admin\BannerController;
use Modules\CMS\Http\Controllers\Admin\GalleryController;
use Modules\UserManagement\Http\Controllers\Admin\UserAccessController;
use Modules\Academic\Http\Controllers\Admin\StudentController as AcademicStudentController;
use Modules\Academic\Http\Controllers\Admin\TutorController as AcademicTutorController;
use Modules\Enrollment\Http\Controllers\EnrollmentOverviewController;
use Modules\Enrollment\Http\Controllers\TutorClassroomController;
use Modules\LMS\Http\Controllers\Admin\AssignmentController as LmsAssignmentController;
use Modules\LMS\Http\Controllers\Admin\MaterialController as LmsMaterialController;
use Modules\LMS\Http\Controllers\LmsModuleController;
use Modules\LMS\Http\Controllers\PortalController;
use Modules\SystemUpdate\Http\Controllers\SystemUpdateController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Routes for admin panel. All routes require authentication and admin role.
|
*/

Route::middleware(['auth', 'role.admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ===== SETTINGS ADMIN ROUTES =====
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('identity', fn() => view()->file(base_path('resources/views/admin/settings/identity/index.blade.php')))->name('identity');
        Route::get('roles', [UserAccessController::class, 'roles'])->name('roles');
        Route::get('branding', fn() => view()->file(base_path('resources/views/admin/settings/branding/index.blade.php')))->name('branding');
        Route::get('theme', fn() => view()->file(base_path('resources/views/admin/settings/theme/index.blade.php')))->name('theme');
        Route::get('login', fn() => view()->file(base_path('resources/views/admin/settings/login/index.blade.php')))->name('login');
        Route::get('website', fn() => view()->file(base_path('resources/views/admin/settings/website/index.blade.php')))->name('website');
        Route::get('email', fn() => view()->file(base_path('resources/views/admin/settings/email/index.blade.php')))->name('email');
        Route::get('whatsapp', fn() => view()->file(base_path('resources/views/admin/settings/whatsapp/index.blade.php')))->name('whatsapp');
        Route::get('backup', fn() => view()->file(base_path('resources/views/admin/settings/backup/index.blade.php')))->name('backup');
        Route::get('maintenance', fn() => view()->file(base_path('resources/views/admin/settings/maintenance/index.blade.php')))->name('maintenance');
        Route::get('system', fn() => view()->file(base_path('resources/views/admin/settings/system/index.blade.php')))->name('system');
           Route::get('update-manager', [SystemUpdateController::class, 'index'])
               ->middleware('can:manageSystemUpdate')
               ->name('update_manager.index');

           Route::get('update-manager/check', [SystemUpdateController::class, 'check'])
               ->middleware('can:manageSystemUpdate')
               ->name('update_manager.check');

           Route::get('update-manager/changelog', [SystemUpdateController::class, 'changelog'])
               ->middleware('can:manageSystemUpdate')
               ->name('update_manager.changelog');

           Route::post('update-manager/run', [SystemUpdateController::class, 'run'])
               ->middleware('can:manageSystemUpdate')
               ->name('update_manager.run');

           // Audit viewer for system updates
           Route::get('update-manager/audits', [\Modules\SystemUpdate\Http\Controllers\SystemUpdateAuditController::class, 'index'])
               ->middleware('can:manageSystemUpdate')
               ->name('update_manager.audits');
    });

    // ===== USER MANAGEMENT ADMIN ROUTES =====
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserAccessController::class, 'index'])->name('index');
        Route::post('/', [UserAccessController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserAccessController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserAccessController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserAccessController::class, 'destroy'])->name('destroy');
        Route::get('/roles', [UserAccessController::class, 'roles'])->name('roles');

        // Backwards-compatible nested 'admin' named routes expected by views
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [UserAccessController::class, 'index'])->name('index');
            Route::post('/', [UserAccessController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserAccessController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserAccessController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserAccessController::class, 'destroy'])->name('destroy');
        });
    });
    Route::get('tutors', [AcademicTutorController::class, 'index'])->name('users.tutors.index');
    Route::get('students', [AcademicStudentController::class, 'index'])->name('users.students.index');

    // ===== CMS Routes (CANONICAL admin.cms.* - Phase 6 Normalisasi) =====
    Route::prefix('cms')->name('cms.')->group(function () {
        Route::get('/', fn() => view('cms::admin.dashboard'))->name('index');

        Route::prefix('posts')->name('posts.')->group(function () {
            Route::get('/', [PostController::class, 'index'])->name('index');
            Route::get('/create', [PostController::class, 'create'])->name('create');
            Route::post('/', [PostController::class, 'store'])->name('store');
            Route::get('/{post}/edit', [PostController::class, 'edit'])->name('edit');
            Route::put('/{post}', [PostController::class, 'update'])->name('update');
            Route::delete('/{post}', [PostController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('announcements')->name('announcements.')->group(function () {
            Route::get('/', [AnnouncementController::class, 'index'])->name('index');
            Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
            Route::post('/', [AnnouncementController::class, 'store'])->name('store');
            Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
            Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
            Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
            Route::post('/{announcement}/publish', [AnnouncementController::class, 'publish'])->name('publish');
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [PostCategoryController::class, 'index'])->name('index');
            Route::get('/create', [PostCategoryController::class, 'create'])->name('create');
            Route::post('/', [PostCategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [PostCategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [PostCategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [PostCategoryController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('pages')->name('pages.')->group(function () {
            Route::get('/', [PageController::class, 'index'])->name('index');
            Route::get('/create', [PageController::class, 'create'])->name('create');
            Route::post('/', [PageController::class, 'store'])->name('store');
            Route::get('/{page}/edit', [PageController::class, 'edit'])->name('edit');
            Route::put('/{page}', [PageController::class, 'update'])->name('update');
            Route::delete('/{page}', [PageController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('banners')->name('banners.')->group(function () {
            Route::get('/', [BannerController::class, 'index'])->name('index');
            Route::get('/create', [BannerController::class, 'create'])->name('create');
            Route::post('/', [BannerController::class, 'store'])->name('store');
            Route::get('/{banner}/edit', [BannerController::class, 'edit'])->name('edit');
            Route::put('/{banner}', [BannerController::class, 'update'])->name('update');
            Route::delete('/{banner}', [BannerController::class, 'destroy'])->name('destroy');
        });

        // Backwards-compatible admin path for galleries (plural)
        Route::get('/galleries', [GalleryController::class, 'index'])->name('galleries.index');

        // Backwards-compatible singular gallery route (menu links use this name)
        Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

        // Legacy website banners previously exposed under 'gallery' URI.
        // Rename to avoid collision with Modules/CMS gallery resource.
        Route::prefix('website-gallery')->name('website.gallery.')->group(function () {
            Route::get('/', [BannerController::class, 'index'])->name('index');
            Route::get('/create', [BannerController::class, 'create'])->name('create');
            Route::post('/', [BannerController::class, 'store'])->name('store');
            Route::get('/{item}/edit', [BannerController::class, 'edit'])->name('edit');
            Route::put('/{item}', [BannerController::class, 'update'])->name('update');
            Route::delete('/{item}', [BannerController::class, 'destroy'])->name('destroy');
        });
    });

    // Legacy admin.website.* routes were archived in ARCHIVE/legacy_cleanup/routes_admin_website_legacy.php
    // and removed from active route registration in Phase 7 cleanup.

    Route::prefix('enrollment')->name('enrollment.')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.enrollment.students.index'))->name('index');
        Route::get('students', [EnrollmentOverviewController::class, 'index'])->name('students.index');
        Route::get('tutors', [TutorClassroomController::class, 'index'])->name('tutors.index');
    });

    Route::prefix('pembelajaran')->name('pembelajaran.')->middleware(['license.valid', 'plan.check:lms'])->group(function () {
        Route::get('/', fn () => redirect()->route('admin.pembelajaran.modules.index'))->name('index');

        // Learning module management
        Route::get('modules', [LmsModuleController::class, 'index'])->name('modules.index');
        Route::get('modules/create', [LmsModuleController::class, 'create'])->name('modules.create');
        Route::post('modules', [LmsModuleController::class, 'store'])->name('modules.store');
        Route::get('modules/{module}/edit', [LmsModuleController::class, 'edit'])->name('modules.edit');
        Route::put('modules/{module}', [LmsModuleController::class, 'update'])->name('modules.update');
        Route::delete('modules/{module}', [LmsModuleController::class, 'destroy'])->name('modules.destroy');

        // Material management
        Route::get('materials', [LmsMaterialController::class, 'index'])->name('materials.index');
        Route::get('materials/create', [LmsMaterialController::class, 'create'])->name('materials.create');
        Route::post('materials', [LmsMaterialController::class, 'store'])->name('materials.store');
        Route::get('materials/{material}/edit', [LmsMaterialController::class, 'edit'])->name('materials.edit');
        Route::put('materials/{material}', [LmsMaterialController::class, 'update'])->name('materials.update');
        Route::delete('materials/{material}', [LmsMaterialController::class, 'destroy'])->name('materials.destroy');

        // Assignment management
        Route::get('assignments', [LmsAssignmentController::class, 'index'])->name('assignments.index');
        Route::get('assignments/create', [LmsAssignmentController::class, 'create'])->name('assignments.create');
        Route::post('assignments', [LmsAssignmentController::class, 'store'])->name('assignments.store');
        Route::get('assignments/{assignment}/edit', [LmsAssignmentController::class, 'edit'])->name('assignments.edit');
        Route::put('assignments/{assignment}', [LmsAssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('assignments/{assignment}', [LmsAssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::get('assignments/{assignment}/submissions', [LmsAssignmentController::class, 'submissions'])->name('assignments.submissions');
        Route::post('assignments/submission/{submission}/grade', [LmsAssignmentController::class, 'grade'])->name('assignments.grade');

        Route::get('quizzes', [PortalController::class, 'quizzes'])->name('quizzes.index');
        Route::get('progress', [PortalController::class, 'progress'])->name('progress.index');
        Route::get('grades', [PortalController::class, 'grades'])->name('grades.index');
        Route::get('certificates', [PortalController::class, 'certificates'])->name('certificates.index');
    });

});