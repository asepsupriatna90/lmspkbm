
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
use Modules\LMS\Http\Controllers\LmsModuleController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Routes for admin panel. All routes require authentication and admin role.
|
*/

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {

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
    Route::get('tutors', fn() => view()->file(base_path('resources/views/admin/users/tutors/index.blade.php')))->name('users.tutors.index');
    Route::get('students', fn() => view()->file(base_path('resources/views/admin/users/students/index.blade.php')))->name('users.students.index');

    // ===== CMS Placeholder Routes (Phase 1 placeholders) =====
    Route::prefix('website')->name('website.')->group(function () {
        Route::get('/', fn() => view('cms::admin.dashboard'))->name('index');

        Route::prefix('articles')->name('articles.')->group(function () {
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
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [PostCategoryController::class, 'index'])->name('index');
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

        Route::prefix('gallery')->name('gallery.')->group(function () {
            Route::get('/', [GalleryController::class, 'index'])->name('index');
            Route::get('/create', [GalleryController::class, 'create'])->name('create');
            Route::post('/', [GalleryController::class, 'store'])->name('store');
            Route::get('/{gallery}/edit', [GalleryController::class, 'edit'])->name('edit');
            Route::put('/{gallery}', [GalleryController::class, 'update'])->name('update');
            Route::delete('/{gallery}', [GalleryController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('banners')->name('banners.')->group(function () {
            Route::get('/', [BannerController::class, 'index'])->name('index');
            Route::get('/create', [BannerController::class, 'create'])->name('create');
            Route::post('/', [BannerController::class, 'store'])->name('store');
            Route::get('/{banner}/edit', [BannerController::class, 'edit'])->name('edit');
            Route::put('/{banner}', [BannerController::class, 'update'])->name('update');
            Route::delete('/{banner}', [BannerController::class, 'destroy'])->name('destroy');
        });

        Route::redirect('settings', '/admin/settings/website')->name('settings');
    });

    // Route::prefix('lms')->name('lms.')->group(function () {
    //     Route::get('/', fn() => redirect()->route('admin.pembelajaran.modules.index'))->name('index');
    //     Route::get('announcements', fn() => view('admin.cms.announcements.index'))->name('announcements.index');
    // });

    // ===== LMS / Pembelajaran Routes =====
    // TODO: Implement in Phase 4
    /*
    Route::prefix('pembelajaran')->name('pembelajaran.')->group(function () {
        Route::get('/', fn() => redirect()->route('admin.pembelajaran.modules.index'))->name('index');
        Route::get('modules', [LmsModuleController::class, 'index'])->name('modules.index');
        Route::get('modules/create', [LmsModuleController::class, 'create'])->name('modules.create');
        Route::post('modules', [LmsModuleController::class, 'store'])->name('modules.store');
        Route::get('modules/{id}/edit', [LmsModuleController::class, 'edit'])->name('modules.edit');
        Route::put('modules/{id}', [LmsModuleController::class, 'update'])->name('modules.update');
        Route::delete('modules/{id}', [LmsModuleController::class, 'destroy'])->name('modules.destroy');
        // Materials CRUD
        Route::get('materials', [Modules\LMS\Http\Controllers\Admin\MaterialController::class, 'index'])->name('materials.index');
        Route::get('materials/create', [Modules\LMS\Http\Controllers\Admin\MaterialController::class, 'create'])->name('materials.create');
        Route::post('materials', [Modules\LMS\Http\Controllers\Admin\MaterialController::class, 'store'])->name('materials.store');
        Route::get('materials/{id}/edit', [Modules\LMS\Http\Controllers\Admin\MaterialController::class, 'edit'])->name('materials.edit');
        Route::put('materials/{id}', [Modules\LMS\Http\Controllers\Admin\MaterialController::class, 'update'])->name('materials.update');
        Route::delete('materials/{id}', [Modules\LMS\Http\Controllers\Admin\MaterialController::class, 'destroy'])->name('materials.destroy');

        // Assignments CRUD
        Route::get('assignments', [Modules\LMS\Http\Controllers\Admin\AssignmentController::class, 'index'])->name('assignments.index');
        Route::get('assignments/create', [Modules\LMS\Http\Controllers\Admin\AssignmentController::class, 'create'])->name('assignments.create');
        Route::post('assignments', [Modules\LMS\Http\Controllers\Admin\AssignmentController::class, 'store'])->name('assignments.store');
        Route::get('assignments/{id}/edit', [Modules\LMS\Http\Controllers\Admin\AssignmentController::class, 'edit'])->name('assignments.edit');
        Route::put('assignments/{id}', [Modules\LMS\Http\Controllers\Admin\AssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('assignments/{id}', [Modules\LMS\Http\Controllers\Admin\AssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::get('assignments/{id}/submissions', [Modules\LMS\Http\Controllers\Admin\AssignmentController::class, 'submissions'])->name('assignments.submissions');
        Route::post('assignments/submissions/{submission}/grade', [Modules\LMS\Http\Controllers\Admin\AssignmentController::class, 'grade'])->name('assignments.submissions.grade');
        Route::get('quizzes', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Quiz',
            'headline' => 'Quiz LMS',
            'message' => 'Quiz aktif, timer, dan hasil ujian akan dipantau di sini.',
        ]))->name('quizzes.index');
        Route::get('progress', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Progress',
            'headline' => 'Progress LMS',
            'message' => 'Pantau progres belajar per siswa per modul di sini.',
        ]))->name('progress.index');
        Route::get('grades', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Nilai',
            'headline' => 'Nilai LMS',
            'message' => 'Nilai akhir berasal dari tugas, quiz, dan penyelesaian modul.',
        ]))->name('grades.index');
        Route::get('certificates', fn() => view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Sertifikat',
            'headline' => 'Sertifikat LMS',
            'message' => 'Sertifikat otomatis tersedia setelah syarat kelulusan terpenuhi.',
        ]))->name('certificates.index');
    });
    */

    // Route::prefix('lms')->name('lms.')->group(function () {
    //     Route::get('/', fn() => redirect()->route('admin.pembelajaran.index'))->name('index');
    //     Route::redirect('modules', '/admin/pembelajaran/modules');
    //     Route::redirect('materials', '/admin/pembelajaran/materials');
    //     Route::redirect('assignments', '/admin/pembelajaran/assignments');
    //     Route::redirect('quizzes', '/admin/pembelajaran/quizzes');
    //     Route::redirect('progress', '/admin/pembelajaran/progress');
    //     Route::redirect('grades', '/admin/pembelajaran/grades');
    //     Route::redirect('certificates', '/admin/pembelajaran/certificates');
    // });

    // ===== CBT Placeholder Routes =====
    Route::prefix('cbt')->name('cbt.')->group(function () {
        Route::get('exams', fn() => view('admin.cbt.exams.index'))->name('exams.index');
        Route::get('question-banks', fn() => view('admin.cbt.question-banks.index'))->name('question-banks.index');
    });

});