@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    @php
        $safeRoute = function (string $name): string {
            return \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
        };

        $breadcrumbs = [
            ['title' => 'Dashboard']
        ];

        $welcomeName = auth()->user()->name ?? 'Administrator';
        $totalStudents = \App\User::where('role', 'siswa')->count();
        $totalTutors = \App\User::where('role', 'tutor')->count();
        $activeClasses = \Illuminate\Support\Facades\Schema::hasTable('classrooms')
            ? \Illuminate\Support\Facades\DB::table('classrooms')->whereNull('deleted_at')->count()
            : 0;
        $totalUsers = \App\User::count();

        $quickActions = [
            [
                'title' => 'Tambah Siswa',
                'description' => 'Daftarkan siswa baru',
                'url' => $safeRoute('admin.enrollment.students.index'),
                'icon' => 'fa-user-plus',
                'bgColor' => 'bg-blue-500'
            ],
            [
                'title' => 'Buat Modul',
                'description' => 'Tambah materi pembelajaran',
                'url' => $safeRoute('admin.pembelajaran.modules.index'),
                'icon' => 'fa-book',
                'bgColor' => 'bg-green-500'
            ],
            [
                'title' => 'Jadwalkan Ujian',
                'description' => 'Atur jadwal ujian online',
                'url' => null,
                'icon' => 'fa-calendar-check',
                'bgColor' => 'bg-purple-500',
                'disabled' => true
            ],
            [
                'title' => 'Buat Artikel',
                'description' => 'Tulis artikel untuk website',
                'url' => $safeRoute('admin.cms.posts.index'),
                'icon' => 'fa-file-alt',
                'bgColor' => 'bg-yellow-500'
            ],
            [
                'title' => 'Lihat Laporan',
                'description' => 'Pantau aktivitas sistem',
                'url' => null,
                'icon' => 'fa-chart-bar',
                'bgColor' => 'bg-red-500',
                'disabled' => true
            ],
            [
                'title' => 'Pengaturan',
                'description' => 'Konfigurasi sistem',
                'url' => $safeRoute('admin.settings.identity'),
                'icon' => 'fa-cogs',
                'bgColor' => 'bg-gray-500'
            ]
        ];
    @endphp

    {{-- Welcome Section --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Selamat datang, {{ $welcomeName }} 👋</h1>
        <p class="text-lg text-gray-600 mt-2">Ringkasan cepat sistem PKBM dan tautan tindakan untuk mempercepat pekerjaan Anda.</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-statistic-card
            title="Total Siswa"
            :value="$totalStudents"
            icon="fa-users"
            bgColor="bg-blue-500"
            change="12"
            changeType="increase"
        />

        <x-statistic-card
            title="Kelas Aktif"
            :value="$activeClasses"
            icon="fa-school"
            bgColor="bg-green-500"
            change="8"
            changeType="increase"
        />

        <x-statistic-card
            title="Total Tutor"
            :value="$totalTutors"
            icon="fa-chalkboard-teacher"
            bgColor="bg-purple-500"
            change="5"
            changeType="increase"
        />

        <x-statistic-card
            title="Status Sistem"
            value="Online"
            icon="fa-check-circle"
            bgColor="bg-yellow-500"
        />
    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
        {{-- Charts Section --}}
        <div class="xl:col-span-2 space-y-6">
            <x-chart-placeholder
                title="Statistik Pembelajaran"
                icon="fa-chart-line"
                placeholder="Grafik progress siswa akan diimplementasi di Phase 4"
            />

            <x-chart-placeholder
                title="Aktivitas Ujian"
                icon="fa-chart-bar"
                placeholder="Statistik ujian online akan diimplementasi di Phase 5"
            />
        </div>

        {{-- Quick Actions Sidebar --}}
        <div>
            <x-quick-actions :actions="$quickActions" />
        </div>
    </div>

    {{-- Recent Activity & System Status --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Activity --}}
        <x-card header="Aktivitas Terbaru" description="Update sistem dan aktivitas terkini">
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-plus text-blue-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Sistem diinisialisasi</p>
                        <p class="text-sm text-gray-500">PKBM LMS + CBT siap untuk pengembangan</p>
                        <p class="text-xs text-gray-400 mt-1">Baru saja</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Modul dikonfigurasi</p>
                        <p class="text-sm text-gray-500">Semua modul sistem telah diinisialisasi</p>
                        <p class="text-xs text-gray-400 mt-1">2 menit yang lalu</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-route text-purple-600"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Routing distandardisasi</p>
                        <p class="text-sm text-gray-500">Sistem routing modular telah diterapkan</p>
                        <p class="text-xs text-gray-400 mt-1">5 menit yang lalu</p>
                    </div>
                </div>
            </div>
        </x-card>

        {{-- System Status --}}
        <x-card header="Status Sistem" description="Monitor kesehatan aplikasi">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-900">Database</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i>
                        Healthy
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-900">File Storage</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i>
                        Healthy
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-900">Cache</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i>
                        Healthy
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-900">Queue Jobs</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        <i class="fas fa-clock mr-1"></i>
                        Pending
                    </span>
                </div>

                <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        Sistem berjalan normal. Semua komponen utama aktif.
                    </p>
                </div>
            </div>
        </x-card>
    </div>

        <!-- Status Sistem -->
        <x-card>
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <dt class="text-sm font-medium text-gray-500 truncate">
                        Status Sistem
                    </dt>
                    <dd class="text-lg font-semibold text-green-600">
                        Online
                    </dd>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Recent Activity -->
        <x-card header="Recent Activity" description="Latest system activities and updates">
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
                            <span class="font-medium">System initialized</span>
                        </p>
                        <p class="text-sm text-gray-500">
                            PKBM LMS + CBT system is ready for development
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            Just now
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
                            <span class="font-medium">Modules configured</span>
                        </p>
                        <p class="text-sm text-gray-500">
                            All system modules have been initialized
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            2 minutes ago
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
                            <span class="font-medium">Development in progress</span>
                        </p>
                        <p class="text-sm text-gray-500">
                            Features are being developed phase by phase
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            Ongoing
                        </p>
                    </div>
                </div>
            </div>
        </x-card>

        <!-- Tindakan Cepat -->
        <x-card header="Tindakan Cepat" description="Tautan tugas administratif yang sering digunakan">
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('admin.users.admin.index') }}" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors text-center">
                    <div class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                        <span class="text-sm font-medium text-gray-900">Tambah Pengguna</span>
                    </div>
                </a>

                <button type="button" class="p-4 border border-gray-200 rounded-lg bg-gray-50 text-center cursor-not-allowed opacity-70">
                    <div class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="text-sm font-medium text-gray-900">Buat Kelas</span>
                        <span class="mt-1 text-[10px] uppercase tracking-[0.2em] text-gray-500">Coming Soon</span>
                    </div>
                </button>

                <button type="button" class="p-4 border border-gray-200 rounded-lg bg-gray-50 text-center cursor-not-allowed opacity-70">
                    <div class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="text-sm font-medium text-gray-900">Tambah Tutor</span>
                        <span class="mt-1 text-[10px] uppercase tracking-[0.2em] text-gray-500">Coming Soon</span>
                    </div>
                </button>

                <button type="button" class="p-4 border border-gray-200 rounded-lg bg-gray-50 text-center cursor-not-allowed opacity-70">
                    <div class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-yellow-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span class="text-sm font-medium text-gray-900">Lihat Laporan</span>
                        <span class="mt-1 text-[10px] uppercase tracking-[0.2em] text-gray-500">Coming Soon</span>
                    </div>
                </button>
            </div>
        </x-card>
    </div>

    <!-- Tabel Contoh -->
    <x-table
        title="Siswa Terbaru"
        description="Pendaftaran siswa terbaru"
        :headers="['Nama', 'Email', 'Kelas', 'Status']"
        :rows="[
            ['John Doe', 'john@example.com', 'Paket A', 'Aktif'],
            ['Jane Smith', 'jane@example.com', 'Paket B', 'Aktif'],
            ['Bob Johnson', 'bob@example.com', 'Paket C', 'Menunggu']
        ]"
        :actions="[['label' => 'Edit', 'disabled' => true, 'url' => null], ['label' => 'Delete', 'disabled' => true, 'url' => null]]"
    />
@endsection