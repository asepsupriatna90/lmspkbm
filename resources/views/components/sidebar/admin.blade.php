@php
    $safeRoute = function (string $name): string {
        return \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
    };
@endphp

@props([
    'menuItems' => [
        ['title' => 'Dashboard', 'icon' => 'fas fa-home', 'route' => 'admin.dashboard', 'url' => route('admin.dashboard')],

        ['key' => 'akademik', 'title' => 'Akademik', 'icon' => 'fas fa-university', 'submenu' => [
            ['title' => 'Tahun Ajaran', 'route' => 'admin.academic.tahun-ajaran.index', 'url' => route('admin.academic.tahun-ajaran.index')],
            ['title' => 'Semester', 'route' => 'admin.academic.semester.index', 'url' => route('admin.academic.semester.index')],
            ['title' => 'Paket', 'route' => 'admin.academic.paket.index', 'url' => route('admin.academic.paket.index')],
            ['title' => 'Kelas', 'route' => 'admin.academic.kelas.index', 'url' => route('admin.academic.kelas.index')],
            ['title' => 'Mata Pelajaran', 'route' => 'admin.academic.mapel.index', 'url' => route('admin.academic.mapel.index')],
            ['title' => 'Jadwal', 'route' => 'admin.academic.jadwal.index', 'url' => route('admin.academic.jadwal.index')],
            ['title' => 'Kalender Akademik', 'route' => 'admin.academic.kalender.index', 'url' => route('admin.academic.kalender.index')]
        ]],

        ['key' => 'website', 'title' => 'Website', 'icon' => 'fas fa-globe', 'submenu' => [
            ['title' => 'Artikel', 'route' => 'admin.website.articles.index', 'url' => route('admin.website.articles.index')],
            ['title' => 'Pengumuman', 'route' => 'admin.website.announcements.index', 'url' => route('admin.website.announcements.index')],
            ['title' => 'Kategori', 'route' => 'admin.website.categories.index', 'url' => route('admin.website.categories.index')],
            ['title' => 'Galeri', 'route' => 'admin.website.gallery.index', 'url' => route('admin.website.gallery.index')],
            ['title' => 'Halaman', 'route' => 'admin.website.pages.index', 'url' => route('admin.website.pages.index')],
            ['title' => 'Banner', 'route' => 'admin.website.banners.index', 'url' => route('admin.website.banners.index')],
            ['title' => 'Tampilan Website', 'route' => 'admin.website.settings', 'url' => route('admin.website.settings')]
        ]],

        ['key' => 'enrollment', 'title' => 'Enrollment', 'icon' => 'fas fa-link', 'submenu' => [
            ['title' => 'Pendaftaran Siswa', 'route' => 'admin.enrollment.students.index', 'url' => route('admin.enrollment.students.index')],
            ['title' => 'Penugasan Tutor', 'route' => 'admin.enrollment.tutors.index', 'url' => route('admin.enrollment.tutors.index')]
        ]],

        ['key' => 'pembelajaran', 'title' => 'Pembelajaran', 'icon' => 'fas fa-book', 'submenu' => [
            ['title' => 'Modul', 'route' => 'admin.pembelajaran.modules.index', 'url' => route('admin.pembelajaran.modules.index')],
            ['title' => 'Materi', 'route' => 'admin.pembelajaran.materials.index', 'url' => route('admin.pembelajaran.materials.index')],
            ['title' => 'Tugas', 'route' => 'admin.pembelajaran.assignments.index', 'url' => route('admin.pembelajaran.assignments.index')],
            ['title' => 'Quiz', 'route' => 'admin.pembelajaran.quizzes.index', 'url' => route('admin.pembelajaran.quizzes.index')],
            ['title' => 'Progress', 'route' => 'admin.pembelajaran.progress.index', 'url' => route('admin.pembelajaran.progress.index')],
            ['title' => 'Nilai', 'route' => 'admin.pembelajaran.grades.index', 'url' => route('admin.pembelajaran.grades.index')],
            ['title' => 'Sertifikat', 'route' => 'admin.pembelajaran.certificates.index', 'url' => route('admin.pembelajaran.certificates.index')]
        ]],

        ['key' => 'ujian', 'title' => 'Ujian', 'icon' => 'fas fa-clipboard-check', 'submenu' => [
            ['title' => 'Jadwal Ujian', 'disabled' => true, 'url' => null],
            ['title' => 'Bank Soal', 'route' => 'admin.cbt.question-banks.index', 'url' => route('admin.cbt.question-banks.index')],
            ['title' => 'Paket Ujian', 'route' => 'admin.cbt.exams.index', 'url' => route('admin.cbt.exams.index')],
            ['title' => 'Token Ujian', 'disabled' => true, 'url' => null],
            ['title' => 'Monitoring', 'disabled' => true, 'url' => null],
            ['title' => 'Hasil Ujian', 'disabled' => true, 'url' => null]
        ]],

        ['key' => 'data_pengguna', 'title' => 'Data Pengguna', 'icon' => 'fas fa-users', 'submenu' => [
            ['title' => 'Siswa', 'route' => 'admin.users.students.index', 'url' => route('admin.users.students.index')],
            ['title' => 'Tutor', 'route' => 'admin.users.tutors.index', 'url' => route('admin.users.tutors.index')],
            ['title' => 'Pengawas', 'disabled' => true, 'url' => null],
            ['title' => 'Alumni', 'disabled' => true, 'url' => null]
        ]],

        ['key' => 'laporan', 'title' => 'Laporan', 'icon' => 'fas fa-chart-pie', 'submenu' => [
            ['title' => 'Akademik', 'disabled' => true, 'url' => null],
            ['title' => 'Pembelajaran', 'disabled' => true, 'url' => null],
            ['title' => 'Ujian', 'disabled' => true, 'url' => null],
            ['title' => 'Aktivitas', 'disabled' => true, 'url' => null],
            ['title' => 'Export Data', 'disabled' => true, 'url' => null]
        ]],

        ['key' => 'pengaturan', 'title' => 'Pengaturan', 'icon' => 'fas fa-cogs', 'submenu' => [
            ['title' => 'Profil', 'route' => 'admin.settings.identity', 'url' => route('admin.settings.identity')],
            ['title' => 'Pengguna & Role', 'route' => 'admin.settings.roles', 'url' => route('admin.settings.roles')],
            ['title' => 'Website', 'route' => 'admin.settings.website', 'url' => route('admin.settings.website')],
            ['title' => 'Pembelajaran', 'disabled' => true, 'url' => null],
            ['title' => 'Ujian', 'disabled' => true, 'url' => null],
            ['title' => 'Integrasi', 'disabled' => true, 'url' => null],
            ['title' => 'Backup & Restore', 'route' => 'admin.settings.backup', 'url' => route('admin.settings.backup')],
            ['title' => 'Sistem', 'route' => 'admin.settings.system', 'url' => route('admin.settings.system')]
        ]]
    ]
])

<x-sidebar :menuItems="$menuItems" />