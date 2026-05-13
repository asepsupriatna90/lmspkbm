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

Route::prefix('admin/scaffold/reporting')->middleware(['web', 'auth', 'isAdmin'])->name('admin.scaffold.reporting.')->group(function () use ($render) {
    $sections = [
        'academic' => 'Akademik',
        'learning' => 'Pembelajaran',
        'cbt' => 'Ujian',
        'activity' => 'Aktivitas',
        'export-data' => 'Export Data',
    ];

    foreach ($sections as $slug => $title) {
        Route::prefix($slug)->name($slug . '.')->group(function () use ($render, $slug, $title) {
            Route::get('/', fn () => $render('Reporting', $title, $title, 'index'))->name('index');
            Route::get('/create', fn () => $render('Reporting', $title, $title, 'create'))->name('create');
            Route::get('/{id}/edit', fn () => $render('Reporting', $title, $title, 'edit'))->name('edit');
            Route::get('/{id}', fn () => $render('Reporting', $title, $title, 'show'))->name('show');
        });
    }
});
