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

Route::prefix('admin/scaffold/users')->middleware(['web', 'auth', 'isAdmin'])->name('admin.scaffold.users.')->group(function () use ($render) {
    $sections = [
        'users' => 'Pengguna',
        'roles' => 'Role',
        'permissions' => 'Permission',
        'students' => 'Siswa',
        'tutors' => 'Tutor',
        'guardians' => 'Pengawas',
        'alumni' => 'Alumni',
    ];

    foreach ($sections as $slug => $title) {
        Route::prefix($slug)->name($slug . '.')->group(function () use ($render, $slug, $title) {
            Route::get('/', fn () => $render('User Management', $title, $title, 'index'))->name('index');
            Route::get('/create', fn () => $render('User Management', $title, $title, 'create'))->name('create');
            Route::get('/{id}/edit', fn () => $render('User Management', $title, $title, 'edit'))->name('edit');
            Route::get('/{id}', fn () => $render('User Management', $title, $title, 'show'))->name('show');
        });
    }
});
