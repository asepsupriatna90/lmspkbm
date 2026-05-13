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

Route::prefix('admin/scaffold/cms')->middleware(['web', 'auth', 'isAdmin'])->name('admin.scaffold.cms.')->group(function () use ($render) {
    $sections = [
        'posts' => 'Artikel',
        'announcements' => 'Pengumuman',
        'banners' => 'Banner',
        'galleries' => 'Galeri',
        'pages' => 'Halaman',
        'menus' => 'Menu',
        'categories' => 'Kategori',
    ];

    foreach ($sections as $slug => $title) {
        Route::prefix($slug)->name($slug . '.')->group(function () use ($render, $slug, $title) {
            Route::get('/', fn () => $render('CMS', $title, $title, 'index'))->name('index');
            Route::get('/create', fn () => $render('CMS', $title, $title, 'create'))->name('create');
            Route::get('/{id}/edit', fn () => $render('CMS', $title, $title, 'edit'))->name('edit');
            Route::get('/{id}', fn () => $render('CMS', $title, $title, 'show'))->name('show');
        });
    }
});
