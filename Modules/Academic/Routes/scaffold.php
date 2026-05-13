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

Route::prefix('admin/scaffold/academic')->middleware(['web', 'auth', 'isAdmin'])->name('admin.scaffold.academic.')->group(function () use ($render) {
    $sections = [
        'tahun-ajaran' => 'Tahun Ajaran',
        'semester' => 'Semester',
        'paket' => 'Paket',
        'kelas' => 'Kelas',
        'mata-pelajaran' => 'Mata Pelajaran',
        'jadwal' => 'Jadwal',
        'kalender-akademik' => 'Kalender Akademik',
    ];

    foreach ($sections as $slug => $title) {
        Route::prefix($slug)->name($slug . '.')->group(function () use ($render, $slug, $title) {
            Route::get('/', fn () => $render('Academic', $title, $title, 'index'))->name('index');
            Route::get('/create', fn () => $render('Academic', $title, $title, 'create'))->name('create');
            Route::get('/{id}/edit', fn () => $render('Academic', $title, $title, 'edit'))->name('edit');
            Route::get('/{id}', fn () => $render('Academic', $title, $title, 'show'))->name('show');
        });
    }
});
