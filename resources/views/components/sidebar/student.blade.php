@php
    $safeRoute = function (string $name): string {
        return \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
    };
@endphp

@props([
    'menuItems' => [
        [
            'title' => 'Dashboard',
            'icon' => 'fas fa-home',
            'route' => 'siswa.dashboard',
            'url' => $safeRoute('siswa.dashboard')
        ],
        [
            'key' => 'pembelajaran',
            'title' => 'Pembelajaran',
            'icon' => 'fas fa-book',
            'submenu' => [
                ['title' => 'Modul', 'route' => 'siswa.lms.modules', 'url' => $safeRoute('siswa.lms.modules')],
                ['title' => 'Materi', 'route' => 'siswa.lms.materials', 'url' => $safeRoute('siswa.lms.materials')],
                ['title' => 'Tugas', 'route' => 'siswa.lms.assignments', 'url' => $safeRoute('siswa.lms.assignments')],
                ['title' => 'Quiz', 'route' => 'siswa.lms.quizzes', 'url' => $safeRoute('siswa.lms.quizzes')],
                ['title' => 'Progress', 'route' => 'siswa.lms.progress', 'url' => $safeRoute('siswa.lms.progress')],
                ['title' => 'Nilai', 'route' => 'siswa.lms.grades', 'url' => $safeRoute('siswa.lms.grades')],
                ['title' => 'Sertifikat', 'route' => 'siswa.lms.certificates', 'url' => $safeRoute('siswa.lms.certificates')]
            ]
        ],
        [
            'key' => 'ujian',
            'title' => 'Ujian Online',
            'icon' => 'fas fa-file-alt',
            'submenu' => [
                ['title' => 'Ujian Tersedia', 'disabled' => true, 'url' => null],
                ['title' => 'Hasil Ujian', 'disabled' => true, 'url' => null]
            ]
        ],
        [
            'title' => 'Profil',
            'icon' => 'fas fa-user',
            'route' => 'siswa.profile',
            'disabled' => true,
            'url' => null
        ]
    ]
])

<x-sidebar
    :menuItems="$menuItems"
    brand="PKBM Student"
    brandIcon="fas fa-user-graduate"
    brandRoute="siswa.dashboard"
    bgColor="bg-blue-800"
/>