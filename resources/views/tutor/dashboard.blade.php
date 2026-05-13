@extends('layouts.tutor')

@section('title', 'Dashboard')

@section('content')

    @php
        $safeRoute = function (string $name): string {
            return \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
        };

        $breadcrumbs = [
            ['title' => 'Dashboard']
        ];

        $welcomeName = auth()->user()->name ?? 'Tutor';
        $activeClasses = \App\User::find(auth()->id())->classes()->count() ?? 0;
        $totalStudents = 0; // TODO: Calculate from enrollments
        $createdModules = 0; // TODO: Calculate from modules
        $pendingAssignments = 0; // TODO: Calculate from assignments

        $quickActions = [
            [
                'title' => 'Kelola Kelas',
                'description' => 'Atur kelas dan siswa',
                'url' => null,
                'icon' => 'fa-chalkboard-teacher',
                'bgColor' => 'bg-blue-500',
                'disabled' => true
            ],
            [
                'title' => 'Buat Modul',
                'description' => 'Tambah materi pembelajaran',
                'url' => $safeRoute('tutor.lms.modules'),
                'icon' => 'fa-book',
                'bgColor' => 'bg-green-500'
            ],
            [
                'title' => 'Buat Tugas',
                'description' => 'Berikan tugas ke siswa',
                'url' => $safeRoute('tutor.lms.assignments'),
                'icon' => 'fa-tasks',
                'bgColor' => 'bg-purple-500'
            ],
            [
                'title' => 'Lihat Laporan',
                'description' => 'Pantau progress siswa',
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
                    <p class="text-gray-600 mt-2">Kelola pembelajaran siswa dan pantau perkembangan mereka</p>
                </div>
                <div class="hidden md:block">
                    <div class="flex items-center space-x-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $activeClasses }}</div>
                            <div class="text-sm text-gray-500">Kelas Aktif</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $totalStudents }}</div>
                            <div class="text-sm text-gray-500">Total Siswa</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ $createdModules }}</div>
                            <div class="text-sm text-gray-500">Modul Dibuat</div>
                        </div>
                    </div>
                </div>
            </div>
        </x-card>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <x-statistic-card
            title="Kelas Aktif"
            :value="$activeClasses"
            icon="fa-school"
            bgColor="bg-green-500"
        />

        <x-statistic-card
            title="Total Siswa"
            :value="$totalStudents"
            icon="fa-users"
            bgColor="bg-blue-500"
        />

        <x-statistic-card
            title="Modul Dibuat"
            :value="$createdModules"
            icon="fa-book"
            bgColor="bg-purple-500"
        />

        <x-statistic-card
            title="Tugas Pending"
            :value="$pendingAssignments"
            icon="fa-clock"
            bgColor="bg-yellow-500"
        />
    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Quick Actions --}}
        <x-card header="Aksi Cepat" description="Fitur utama untuk mengelola pembelajaran">
            <x-quick-actions :actions="$quickActions" />
        </x-card>

        {{-- Recent Activity --}}
        <x-card header="Aktivitas Terbaru" description="Update dari siswa dan sistem">
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-plus text-blue-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Siswa baru terdaftar</p>
                        <p class="text-sm text-gray-500">Ahmad telah bergabung di kelas Matematika</p>
                        <p class="text-xs text-gray-400 mt-1">1 jam yang lalu</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Tugas dikumpulkan</p>
                        <p class="text-sm text-gray-500">5 siswa telah mengumpulkan tugas Bahasa Indonesia</p>
                        <p class="text-xs text-gray-400 mt-1">3 jam yang lalu</p>
                    </div>
                </div>
            </div>
        </x-card>
    </div>

    {{-- Teaching Analytics --}}
    <x-card header="Analitik Pengajaran" description="Pantau efektivitas pembelajaran">
        <x-chart-placeholder
            title="Statistik Siswa"
            icon="fa-chart-bar"
            placeholder="Grafik analitik akan diimplementasi di Phase 4"
        />
    </x-card>
</x-tutor-layout>
                        <span class="text-sm font-medium text-gray-900">Kelola Kelas</span>
                        <span class="text-xs text-yellow-600 mt-1">Sedang Dikembangkan</span>
                    </div>
                </button>

                <button class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-green-600 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span class="text-sm font-medium text-gray-900">Buat Modul</span>
                        <span class="text-xs text-yellow-600 mt-1">Sedang Dikembangkan</span>
                    </div>
                </button>

                <button class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-purple-600 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="text-sm font-medium text-gray-900">Upload Materi</span>
                        <span class="text-xs text-yellow-600 mt-1">Sedang Dikembangkan</span>
                    </div>
                </button>

                <button class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-orange-600 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="text-sm font-medium text-gray-900">Buat Tugas</span>
                        <span class="text-xs text-yellow-600 mt-1">Sedang Dikembangkan</span>
                    </div>
                </button>
            </div>
        </x-card>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Kelas Overview -->
        <x-card header="Kelas Saya" description="Daftar kelas yang Anda kelola">
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">Paket A - Semester 1</h4>
                            <p class="text-sm text-gray-500">-- siswa</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Aktif
                    </span>
                </div>

                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">Paket B - Semester 2</h4>
                            <p class="text-sm text-gray-500">-- siswa</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        Dalam Pengembangan
                    </span>
                </div>

                <div class="text-center py-4">
                    <span class="text-sm text-gray-500">Fitur kelas akan diimplementasikan pada fase berikutnya</span>
                </div>
            </div>
        </x-card>

        <!-- Recent Activities -->
        <x-card header="Aktivitas Terbaru" description="Update terbaru dari sistem pembelajaran">
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900">
                            <span class="font-medium">Tutor panel initialized</span>
                        </p>
                        <p class="text-sm text-gray-500">
                            Sistem tutor siap untuk pengembangan fitur pembelajaran
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            Baru saja
                        </p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900">
                            <span class="font-medium">UI foundation complete</span>
                        </p>
                        <p class="text-sm text-gray-500">
                            Komponen dasar tutor panel telah dibuat
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            5 menit yang lalu
                        </p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900">
                            <span class="font-medium">Fitur dalam pengembangan</span>
                        </p>
                        <p class="text-sm text-gray-500">
                            Modul, materi, tugas, quiz, refleksi, dan penilaian akan ditambahkan
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            Dalam pengembangan
                        </p>
                    </div>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Learning Modules Preview -->
    <x-card header="Pratinjau Modul Pembelajaran" description="Struktur modul yang akan diimplementasikan">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Modul Card -->
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Modul Pembelajaran</h3>
                        <span class="text-sm text-yellow-600">Sedang Dikembangkan</span>
                    </div>
                </div>
                <p class="text-sm text-gray-600 mb-4">
                    Struktur pembelajaran berurutan: Materi → Video → Tugas → Quiz → Refleksi
                </p>
                <div class="space-y-2">
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                        Materi teks dan dokumen
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Video pembelajaran
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-orange-500 rounded-full mr-2"></span>
                        Tugas praktis
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-purple-500 rounded-full mr-2"></span>
                        Quiz evaluasi
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-pink-500 rounded-full mr-2"></span>
                        Refleksi siswa
                    </div>
                </div>
            </div>

            <!-- Quiz Card -->
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Sistem Quiz</h3>
                        <span class="text-sm text-yellow-600">Sedang Dikembangkan</span>
                    </div>
                </div>
                <p class="text-sm text-gray-600 mb-4">
                    Bank soal dengan berbagai jenis pertanyaan dan penilaian otomatis
                </p>
                <div class="space-y-2">
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-purple-500 rounded-full mr-2"></span>
                        Pilihan ganda
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                        Essay
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Benar/Salah
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-orange-500 rounded-full mr-2"></span>
                        Timer otomatis
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-pink-500 rounded-full mr-2"></span>
                        Penilaian instan
                    </div>
                </div>
            </div>

            <!-- Assessment Card -->
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Penilaian & Grading</h3>
                        <span class="text-sm text-yellow-600">Sedang Dikembangkan</span>
                    </div>
                </div>
                <p class="text-sm text-gray-600 mb-4">
                    Sistem penilaian komprehensif untuk melacak perkembangan siswa
                </p>
                <div class="space-y-2">
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Nilai otomatis
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                        Feedback tutor
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-purple-500 rounded-full mr-2"></span>
                        Progress tracking
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-orange-500 rounded-full mr-2"></span>
                        Laporan nilai
                    </div>
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="w-2 h-2 bg-pink-500 rounded-full mr-2"></span>
                        Sertifikat
                    </div>
                </div>
            </div>
        </div>
    </x-card>
@endsection
