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

Route::prefix('admin/scaffold/cbt')->middleware(['web', 'auth', 'isAdmin'])->name('admin.scaffold.cbt.')->group(function () use ($render) {
    $sections = [
        'exams' => 'Ujian',
        'schedules' => 'Jadwal Ujian',
        'question-banks' => 'Bank Soal',
        'tokens' => 'Token Ujian',
        'monitoring' => 'Monitoring',
        'results' => 'Hasil Ujian',
    ];

    foreach ($sections as $slug => $title) {
        Route::prefix($slug)->name($slug . '.')->group(function () use ($render, $slug, $title) {
            Route::get('/', fn () => $render('CBT', $title, $title, 'index'))->name('index');
            Route::get('/create', fn () => $render('CBT', $title, $title, 'create'))->name('create');
            Route::get('/{id}/edit', fn () => $render('CBT', $title, $title, 'edit'))->name('edit');
            Route::get('/{id}', fn () => $render('CBT', $title, $title, 'show'))->name('show');
        });
    }
});
