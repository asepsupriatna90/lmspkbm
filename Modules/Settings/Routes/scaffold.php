<?php

use Illuminate\Support\Facades\Route;

$render = function (string $module, string $section, string $title, string $mode) {
    return view('components.module-skeleton', [
        'module' => $module,
        'section' => $section,
        'title' => $title,
        'mode' => $mode,
    ]);
};

Route::prefix('admin/scaffold/settings')->middleware(['web', 'auth', 'isAdmin'])->name('admin.scaffold.settings.')->group(function () use ($render) {
    $sections = [
        'profile' => 'Profil',
        'website' => 'Website',
        'learning' => 'Pembelajaran',
        'exam' => 'Ujian',
        'integration' => 'Integrasi',
        'backup' => 'Backup & Restore',
        'system' => 'Sistem',
        'theme' => 'Tampilan',
        'users' => 'Pengguna & Role',
    ];

    foreach ($sections as $slug => $title) {
        Route::prefix($slug)->name($slug . '.')->group(function () use ($render, $slug, $title) {
            Route::get('/', fn () => $render('Settings', $title, $title, 'index'))->name('index');
            Route::get('/create', fn () => $render('Settings', $title, $title, 'create'))->name('create');
            Route::get('/{id}/edit', fn () => $render('Settings', $title, $title, 'edit'))->name('edit');
            Route::get('/{id}', fn () => $render('Settings', $title, $title, 'show'))->name('show');
        });
    }
});
