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

Route::prefix('admin/scaffold/lms')->middleware(['web', 'auth', 'isAdmin'])->name('admin.scaffold.lms.')->group(function () use ($render) {
    $sections = [
        'modules' => 'Modul',
        'materials' => 'Materi',
        'assignments' => 'Tugas',
        'quizzes' => 'Quiz',
        'reflections' => 'Refleksi',
        'progress' => 'Progress',
        'grades' => 'Nilai',
        'certificates' => 'Sertifikat',
    ];

    foreach ($sections as $slug => $title) {
        Route::prefix($slug)->name($slug . '.')->group(function () use ($render, $slug, $title) {
            Route::get('/', fn () => $render('LMS', $title, $title, 'index'))->name('index');
            Route::get('/create', fn () => $render('LMS', $title, $title, 'create'))->name('create');
            Route::get('/{id}/edit', fn () => $render('LMS', $title, $title, 'edit'))->name('edit');
            Route::get('/{id}', fn () => $render('LMS', $title, $title, 'show'))->name('show');
        });
    }
});
