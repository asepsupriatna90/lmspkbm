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
            'route' => 'tutor.dashboard',
            'url' => $safeRoute('tutor.dashboard')
        ],
        [
            'key' => 'pembelajaran',
            'title' => 'Pembelajaran',
            'icon' => 'fas fa-book',
            'submenu' => [
                ['title' => 'Modul', 'route' => 'tutor.lms.modules', 'url' => $safeRoute('tutor.lms.modules')],
                ['title' => 'Materi', 'route' => 'tutor.lms.materials', 'url' => $safeRoute('tutor.lms.materials')],
                ['title' => 'Tugas', 'route' => 'tutor.lms.assignments', 'url' => $safeRoute('tutor.lms.assignments')],
                ['title' => 'Quiz', 'route' => 'tutor.lms.quizzes', 'url' => $safeRoute('tutor.lms.quizzes')],
                ['title' => 'Progress', 'route' => 'tutor.lms.progress', 'url' => $safeRoute('tutor.lms.progress')],
                ['title' => 'Nilai', 'route' => 'tutor.lms.grades', 'url' => $safeRoute('tutor.lms.grades')],
                ['title' => 'Sertifikat', 'route' => 'tutor.lms.certificates', 'url' => $safeRoute('tutor.lms.certificates')]
            ]
        ],
        [
            'key' => 'kelas',
            'title' => 'Kelas Saya',
            'icon' => 'fas fa-chalkboard-teacher',
            'submenu' => [
                ['title' => 'Daftar Kelas', 'disabled' => true, 'url' => null],
                ['title' => 'Jadwal Mengajar', 'disabled' => true, 'url' => null]
            ]
        ],
        [
            'key' => 'ujian',
            'title' => 'Ujian',
            'icon' => 'fas fa-file-alt',
            'submenu' => [
                ['title' => 'Bank Soal', 'disabled' => true, 'url' => null],
                ['title' => 'Jadwal Ujian', 'disabled' => true, 'url' => null],
                ['title' => 'Hasil Ujian', 'disabled' => true, 'url' => null]
            ]
        ]
    ]
])

<x-sidebar
    :menuItems="$menuItems"
    brand="PKBM Tutor"
    brandIcon="fas fa-chalkboard-teacher"
    brandRoute="tutor.dashboard"
    bgColor="bg-green-800"
/>