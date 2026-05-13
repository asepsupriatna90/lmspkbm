@extends('layouts.student')

@section('title', 'Dashboard')

@section('content')

    @php
        $safeRoute = function (string $name): string {
            return \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
        };

        $breadcrumbs = [
            ['title' => 'Dashboard']
        ];

        $welcomeName = auth()->user()->name ?? 'Siswa';
        $enrolledClasses = \App\User::find(auth()->id())->enrollments()->count() ?? 0;
        $completedModules = 0; // TODO: Calculate from progress
        $totalPoints = 0; // TODO: Calculate from achievements
        $upcomingAssignments = 0; // TODO: Calculate from assignments

        $quickActions = [
            [
                'title' => 'Lihat Modul',
                'description' => 'Akses materi pembelajaran',
                'url' => $safeRoute('siswa.lms.modules'),
                'icon' => 'fa-book',
                'bgColor' => 'bg-blue-500'
            ],
            [
                'title' => 'Kerjakan Tugas',
                'description' => 'Lengkapi tugas yang diberikan',
                'url' => $safeRoute('siswa.lms.assignments'),
                'icon' => 'fa-tasks',
                'bgColor' => 'bg-green-500'
            ],
            [
                'title' => 'Ikuti Quiz',
                'description' => 'Test pengetahuan Anda',
                'url' => $safeRoute('siswa.lms.quizzes'),
                'icon' => 'fa-question-circle',
                'bgColor' => 'bg-purple-500'
            ],
            [
                'title' => 'Lihat Nilai',
                'description' => 'Pantau progress belajar',
                'url' => null,
                'icon' => 'fa-chart-bar',
                'bgColor' => 'bg-yellow-500',
                'disabled' => true
            ]
        ];
    @endphp

    {{-- Welcome Section --}}
    <div class="mb-8">
        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Selamat Datang, {{ $welcomeName }}! 👋</h2>
                    <p class="text-gray-600 mt-2">Lanjutkan perjalanan belajar Anda di PKBM. Tetap semangat dan fokus!</p>
                </div>
                <div class="hidden md:block">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-indigo-600">{{ $totalPoints }}</div>
                        <div class="text-sm text-gray-500">Poin Belajar</div>
                    </div>
                </div>
            </div>
        </x-card>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <x-statistic-card
            title="Kelas Terdaftar"
            :value="$enrolledClasses"
            icon="fa-school"
            bgColor="bg-blue-500"
        />

        <x-statistic-card
            title="Modul Selesai"
            :value="$completedModules"
            icon="fa-check-circle"
            bgColor="bg-green-500"
        />

        <x-statistic-card
            title="Tugas Mendatang"
            :value="$upcomingAssignments"
            icon="fa-calendar-alt"
            bgColor="bg-yellow-500"
        />

        <x-statistic-card
            title="Poin Belajar"
            :value="$totalPoints"
            icon="fa-trophy"
            bgColor="bg-purple-500"
        />
    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Quick Actions --}}
        <x-card header="Aksi Cepat" description="Fitur utama untuk belajar">
            <x-quick-actions :actions="$quickActions" />
        </x-card>

        {{-- Recent Activity --}}
        <x-card header="Aktivitas Terbaru" description="Update pembelajaran Anda">
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-book text-blue-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Modul baru tersedia</p>
                        <p class="text-sm text-gray-500">Pelajari materi terbaru tentang PKBM</p>
                        <p class="text-xs text-gray-400 mt-1">2 jam yang lalu</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Tugas selesai</p>
                        <p class="text-sm text-gray-500">Anda telah menyelesaikan tugas matematika</p>
                        <p class="text-xs text-gray-400 mt-1">1 hari yang lalu</p>
                    </div>
                </div>
            </div>
        </x-card>
    </div>

    {{-- Learning Progress --}}
    <x-card header="Progress Pembelajaran" description="Pantau perkembangan belajar Anda">
        <x-chart-placeholder
            title="Grafik Progress"
            icon="fa-chart-line"
            placeholder="Grafik progress akan diimplementasi di Phase 4"
        />
    </x-card>
</x-student-layout>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Progress Belajar
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                --%
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Ujian Mendatang
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                --
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Tugas Aktif
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                --
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Learning Progress -->
        <div class="lg:col-span-2">
            <x-card header="Progress Pembelajaran" description="Pantau perkembangan belajar Anda">
                <div class="space-y-6">
                    <!-- Paket A Progress -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">Paket A</h4>
                                <p class="text-sm text-gray-600">Dasar-dasar pembelajaran</p>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold text-indigo-600">--%</div>
                                <div class="text-sm text-gray-500">Selesai</div>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3 mb-2">
                            <div class="bg-indigo-600 h-3 rounded-full" style="width: 0%"></div>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>-- modul selesai</span>
                            <span>-- modul total</span>
                        </div>
                    </div>

                    <!-- Paket B Progress -->
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">Paket B</h4>
                                <p class="text-sm text-gray-600">Pengembangan kompetensi</p>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold text-green-600">--%</div>
                                <div class="text-sm text-gray-500">Selesai</div>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3 mb-2">
                            <div class="bg-green-600 h-3 rounded-full" style="width: 0%"></div>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>-- modul selesai</span>
                            <span>-- modul total</span>
                        </div>
                    </div>

                    <!-- Paket C Progress -->
                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">Paket C</h4>
                                <p class="text-sm text-gray-600">Spesialisasi dan profesi</p>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold text-purple-600">--%</div>
                                <div class="text-sm text-gray-500">Selesai</div>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3 mb-2">
                            <div class="bg-purple-600 h-3 rounded-full" style="width: 0%"></div>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>-- modul selesai</span>
                            <span>-- modul total</span>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Sidebar Content -->
        <div class="space-y-6">
            <!-- Upcoming Exams -->
            <x-card header="Ujian Mendatang" description="Jadwal ujian yang akan datang">
                <div class="space-y-4">
                    <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="text-sm font-medium text-gray-900">Ujian Matematika</h4>
                            <p class="text-sm text-gray-500">Paket A - Semester 1</p>
                            <p class="text-xs text-red-600 mt-1">-- hari lagi</p>
                        </div>
                    </div>

                    <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="text-sm font-medium text-gray-900">Ujian Bahasa Indonesia</h4>
                            <p class="text-sm text-gray-500">Paket B - Semester 2</p>
                            <p class="text-xs text-yellow-600 mt-1">-- hari lagi</p>
                        </div>
                    </div>

                    <div class="text-center py-4">
                        <span class="text-sm text-gray-500">Sistem ujian akan diaktifkan pada fase berikutnya</span>
                    </div>
                </div>
            </x-card>

            <!-- Active Assignments -->
            <x-card header="Tugas Aktif" description="Tugas yang perlu dikerjakan">
                <div class="space-y-4">
                    <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="text-sm font-medium text-gray-900">Tugas Matematika</h4>
                            <p class="text-sm text-gray-500">Aljabar Linear - Deadline: --</p>
                            <div class="flex items-center mt-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: 0%"></div>
                                </div>
                                <span class="ml-2 text-xs text-gray-500">--%</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="text-sm font-medium text-gray-900">Tugas Bahasa</h4>
                            <p class="text-sm text-gray-500">Esai Sastra - Deadline: --</p>
                            <div class="flex items-center mt-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: 0%"></div>
                                </div>
                                <span class="ml-2 text-xs text-gray-500">--%</span>
                            </div>
                        </div>
                    </div>

                    <div class="text-center py-4">
                        <span class="text-sm text-gray-500">Sistem tugas akan diaktifkan pada fase berikutnya</span>
                    </div>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Learning Modules & Announcements -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Active Modules -->
        <x-card header="Modul Pembelajaran Aktif" description="Modul yang sedang Anda pelajari">
            <div class="space-y-4">
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Matematika Dasar</h4>
                                <p class="text-xs text-gray-500">Paket A - Modul 1</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            Dalam Proses
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Progress</span>
                            <span class="font-medium">--%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-indigo-600 h-2 rounded-full" style="width: 0%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500">
                            <span>-- dari -- materi</span>
                            <span>Terakhir: --</span>
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Bahasa Indonesia</h4>
                                <p class="text-xs text-gray-500">Paket A - Modul 2</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            Belum Dimulai
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Progress</span>
                            <span class="font-medium">0%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: 0%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500">
                            <span>0 dari -- materi</span>
                            <span>Belum mulai</span>
                        </div>
                    </div>
                </div>

                <div class="text-center py-4">
                    <span class="text-sm text-gray-500">Modul pembelajaran akan diaktifkan pada fase berikutnya</span>
                </div>
            </div>
        </x-card>

        <!-- Announcements & Certificates -->
        <div class="space-y-6">
            <!-- Announcements -->
            <x-card header="Pengumuman" description="Informasi penting dari tutor">
                <div class="space-y-4">
                    <div class="border-l-4 border-blue-500 pl-4 py-2">
                        <h4 class="text-sm font-medium text-gray-900">Selamat Datang di PKBM LMS</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Sistem pembelajaran online PKBM telah aktif. Mulai perjalanan belajar Anda sekarang!
                        </p>
                        <p class="text-xs text-gray-500 mt-2">--</p>
                    </div>

                    <div class="border-l-4 border-green-500 pl-4 py-2">
                        <h4 class="text-sm font-medium text-gray-900">Jadwal Kelas Baru</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Kelas Paket A akan dimulai minggu depan. Pastikan Anda siap dengan materi persiapan.
                        </p>
                        <p class="text-xs text-gray-500 mt-2">--</p>
                    </div>

                    <div class="border-l-4 border-yellow-500 pl-4 py-2">
                        <h4 class="text-sm font-medium text-gray-900">Pengingat Ujian</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Ujian tengah semester akan dilaksanakan dalam -- hari. Persiapkan diri dengan baik.
                        </p>
                        <p class="text-xs text-gray-500 mt-2">--</p>
                    </div>

                    <div class="text-center py-4">
                        <span class="text-sm text-gray-500">Sistem pengumuman akan diaktifkan pada fase berikutnya</span>
                    </div>
                </div>
            </x-card>

            <!-- Certificates -->
            <x-card header="Sertifikat Saya" description="Prestasi yang telah diraih">
                <div class="space-y-4">
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Sertifikat</h4>
                        <p class="text-sm text-gray-600">
                            Sertifikat akan muncul setelah Anda menyelesaikan modul pembelajaran dan ujian
                        </p>
                    </div>

                    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-lg p-4 border border-yellow-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Target Sertifikat</h4>
                                <p class="text-sm text-gray-600">Selesaikan -- modul untuk mendapatkan sertifikat pertama</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center py-2">
                        <span class="text-sm text-gray-500">Sistem sertifikat akan diaktifkan pada fase berikutnya</span>
                    </div>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Profile Section Placeholder -->
    <x-card header="Profil Pembelajar" description="Informasi dan pengaturan akun Anda">
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-lg p-6">
            <div class="flex items-center space-x-6">
                <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-900">{{ Auth::user()->name ?? 'Nama Siswa' }}</h3>
                    <p class="text-gray-600">{{ Auth::user()->email ?? 'email@pkbm.id' }}</p>
                    <div class="flex items-center space-x-4 mt-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                            Siswa PKBM
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            Aktif
                        </span>
                    </div>
                </div>
                <div class="text-right">
                    <button class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Profil
                        <span class="ml-auto inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            Segera
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </x-card>
@endsection
