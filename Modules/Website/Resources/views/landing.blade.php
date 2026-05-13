<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>PKBM THI — Platform Pembelajaran Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="antialiased text-slate-800 bg-gradient-to-b from-sky-50 to-white">
    <nav class="bg-white/70 backdrop-blur sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-green-500 to-teal-400 flex items-center justify-center text-white font-bold">THI</div>
                    <div>
                        <div class="font-semibold">PKBM Tanwirul Hayat Insani</div>
                        <div class="text-xs text-slate-500">Platform Pembelajaran Digital</div>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-6">
                    <a href="#about" class="text-slate-700 hover:text-sky-600">Tentang</a>
                    <a href="#program" class="text-slate-700 hover:text-sky-600">Program</a>
                    <a href="#features" class="text-slate-700 hover:text-sky-600">LMS</a>
                    <a href="#cbt" class="text-slate-700 hover:text-sky-600">CBT</a>
                    <a href="#announcements" class="text-slate-700 hover:text-sky-600">Pengumuman</a>
                    <a href="#contact" class="text-slate-700 hover:text-sky-600">Kontak</a>
                </div>

                <div class="flex items-center gap-3">
                    <a href="/login" class="px-4 py-2 bg-sky-600 text-white rounded-md hover:bg-sky-700">Login</a>
                    <button class="md:hidden" x-data @click="$dispatch('toggle-mobile')">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="mt-8">
        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Platform Pembelajaran Digital<br class="hidden sm:inline">PKBM Tanwirul Hayat Insani</h1>
                <p class="mt-4 text-slate-600">Belajar fleksibel, terjangkau, dan berkualitas — kapan saja, di mana saja. Platform LMS & CBT untuk mendukung pembelajaran peserta didik.</p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="/login" class="inline-flex items-center px-4 py-2 bg-sky-600 text-white rounded-md">Masuk LMS</a>
                    <a href="#program" class="inline-flex items-center px-4 py-2 border border-slate-200 rounded-md">Jelajahi Program</a>
                    <a href="#contact" class="inline-flex items-center px-4 py-2 text-slate-700 rounded-md">Kontak</a>
                </div>

                <div class="mt-8 grid grid-cols-3 gap-4">
                    <div class="p-4 bg-white rounded-lg shadow-sm">
                        <div class="text-sm text-slate-500">Siswa Terdaftar</div>
                        <div class="text-2xl font-bold">1,234</div>
                    </div>
                    <div class="p-4 bg-white rounded-lg shadow-sm">
                        <div class="text-sm text-slate-500">Tutor</div>
                        <div class="text-2xl font-bold">12</div>
                    </div>
                    <div class="p-4 bg-white rounded-lg shadow-sm">
                        <div class="text-sm text-slate-500">Modul</div>
                        <div class="text-2xl font-bold">48</div>
                    </div>
                </div>
            </div>

            <div class="order-first md:order-last">
                <div class="w-full bg-white rounded-2xl shadow-xl p-6">
                    <div class="h-64 bg-gradient-to-br from-sky-100 to-white rounded-xl flex items-center justify-center text-sky-600">Illustration Placeholder</div>
                    <p class="mt-4 text-sm text-slate-500">Platform visualisasi dan akses ke materi, video, tugas, dan evaluasi.</p>
                </div>
            </div>
        </section>

        <section id="about" class="bg-white py-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold">Tentang PKBM THI</h2>
                <div class="mt-4 grid md:grid-cols-3 gap-6">
                    <div class="p-6 bg-slate-50 rounded-lg">
                        <h3 class="font-semibold">Sejarah Singkat</h3>
                        <p class="mt-2 text-sm text-slate-600">PKBM Tanwirul Hayat Insani bergerak di bidang pendidikan alternatif dan inklusif untuk masyarakat.</p>
                    </div>
                    <div class="p-6 bg-slate-50 rounded-lg">
                        <h3 class="font-semibold">Visi</h3>
                        <p class="mt-2 text-sm text-slate-600">Mewujudkan pendidikan berkualitas untuk semua lapisan masyarakat.</p>
                    </div>
                    <div class="p-6 bg-slate-50 rounded-lg">
                        <h3 class="font-semibold">Misi</h3>
                        <p class="mt-2 text-sm text-slate-600">Memberdayakan peserta didik dengan metode fleksibel dan terjangkau.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="program" class="py-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold">Program Paket</h2>
                <div class="mt-6 grid md:grid-cols-3 gap-6">
                    <div class="p-6 bg-white rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold">Paket A</h3>
                            <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded">Belajar Fleksibel</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">Program dasar untuk literasi dan numerasi.</p>
                    </div>

                    <div class="p-6 bg-white rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold">Paket B</h3>
                            <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded">Belajar Fleksibel</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">Program menengah dengan pendalaman keterampilan.</p>
                    </div>

                    <div class="p-6 bg-white rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold">Paket C</h3>
                            <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded">Belajar Fleksibel</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">Program lanjutan untuk kesiapan kerja dan sertifikasi.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="bg-slate-50 py-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold">Fitur LMS</h2>
                <div class="mt-6 grid md:grid-cols-3 gap-6">
                    <div class="p-6 bg-white rounded-lg shadow">
                        <h4 class="font-semibold">Materi Online</h4>
                        <p class="text-sm text-slate-600 mt-2">Akses materi terstruktur.</p>
                    </div>
                    <div class="p-6 bg-white rounded-lg shadow">
                        <h4 class="font-semibold">Video Pembelajaran</h4>
                        <p class="text-sm text-slate-600 mt-2">Video terintegrasi untuk setiap modul.</p>
                    </div>
                    <div class="p-6 bg-white rounded-lg shadow">
                        <h4 class="font-semibold">Tugas & Quiz</h4>
                        <p class="text-sm text-slate-600 mt-2">Tugas dan evaluasi untuk pengukuran belajar.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="cbt" class="py-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold">CBT (Coming Soon)</h2>
                <p class="mt-2 text-sm text-slate-600">Fitur Ujian Online, Token, Timer, dan Nilai Otomatis — sedang dikembangkan.</p>
            </div>
        </section>

        <section id="flow" class="bg-white py-12">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h3 class="text-xl font-semibold">Alur Pembelajaran</h3>
                <div class="mt-6 flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="p-4 bg-slate-50 rounded-lg">Materi</div>
                    <div class="p-4 bg-slate-50 rounded-lg">Video</div>
                    <div class="p-4 bg-slate-50 rounded-lg">Tugas</div>
                    <div class="p-4 bg-slate-50 rounded-lg">Quiz</div>
                    <div class="p-4 bg-slate-50 rounded-lg">Refleksi</div>
                </div>
            </div>
        </section>

        <section id="portal" class="py-12 bg-slate-50">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold">Portal Akses</h2>
                <div class="mt-6 grid md:grid-cols-3 gap-6">
                    <a href="/login" class="p-6 bg-white rounded-lg shadow hover:shadow-md text-center">
                        <div class="font-semibold">Admin</div>
                        <div class="text-sm text-slate-500 mt-2">Akses admin untuk manajemen sistem</div>
                    </a>
                    <a href="/login" class="p-6 bg-white rounded-lg shadow hover:shadow-md text-center">
                        <div class="font-semibold">Tutor</div>
                        <div class="text-sm text-slate-500 mt-2">Akses tutor untuk upload materi dan penilaian</div>
                    </a>
                    <a href="/login" class="p-6 bg-white rounded-lg shadow hover:shadow-md text-center">
                        <div class="font-semibold">Siswa</div>
                        <div class="text-sm text-slate-500 mt-2">Akses pembelajaran dan pengumpulan tugas</div>
                    </a>
                </div>
            </div>
        </section>

        <section id="announcements" class="py-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold">Pengumuman</h2>
                <div class="mt-4 grid md:grid-cols-3 gap-4">
                    <div class="p-4 bg-white rounded-lg shadow">Tidak ada pengumuman saat ini.</div>
                    <div class="p-4 bg-white rounded-lg shadow">-</div>
                    <div class="p-4 bg-white rounded-lg shadow">-</div>
                </div>
            </div>
        </section>

        <section id="faq" class="bg-slate-50 py-12">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold">FAQ</h2>
                <div class="mt-4 space-y-2" x-data="{}">
                    <div x-data="{open:false}" class="bg-white rounded-lg shadow">
                        <button @click="open = !open" class="w-full text-left p-4 flex justify-between">Bagaimana cara mendaftar?<span x-text="open ? '-' : '+'"></span></button>
                        <div x-show="open" class="p-4 text-sm text-slate-600">Daftar melalui formulir pendaftaran pada portal.</div>
                    </div>
                    <div x-data="{open:false}" class="bg-white rounded-lg shadow">
                        <button @click="open = !open" class="w-full text-left p-4 flex justify-between">Bagaimana cara login?<span x-text="open ? '-' : '+'"></span></button>
                        <div x-show="open" class="p-4 text-sm text-slate-600">Gunakan email dan password yang terdaftar.</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="py-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold">Kontak</h2>
                <div class="mt-4 grid md:grid-cols-2 gap-6">
                    <div class="p-6 bg-white rounded-lg shadow">
                        <p class="text-sm">Alamat: Jl. Contoh No.1, Kota</p>
                        <p class="text-sm mt-2">Email: info@pkbmthi.example</p>
                        <p class="text-sm mt-2">WhatsApp: +62 812-3456-7890</p>
                    </div>
                    <div class="p-6 bg-white rounded-lg shadow">Map Placeholder</div>
                </div>
            </div>
        </section>

        <footer class="bg-white py-6 mt-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-slate-500">
                © PKBM Tanwirul Hayat Insani — Semua hak dilindungi.
            </div>
        </footer>
    </main>
</body>
</html>
@extends('website::layouts.website')

@section('content')
    <section id="home" class="bg-gradient-to-br from-slate-50 via-slate-100 to-white">
        <div class="mx-auto max-w-7xl px-6 py-20 lg:flex lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">PKBM LMS + CBT</p>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl">Digital school platform for modern PKBM learning.</h1>
                <p class="mt-6 max-w-xl text-base leading-8 text-slate-600">A clean public website with integrated access to LMS and CBT portals. Build trust with students, tutors, and administrators while keeping the portal experience simple and professional.</p>
                <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                    <a href="{{ route('login') }}" @click.prevent="loginOpen = true" class="button-primary rounded-full px-6 py-3 text-sm font-semibold">Masuk Portal</a>
                    <a href="{{ route('website.features') }}" class="button-secondary rounded-full px-6 py-3 text-sm font-semibold">Lihat Fitur</a>
                </div>
                <div class="mt-12 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-semibold text-slate-900">Professional branding</p>
                        <p class="mt-2 text-sm text-slate-600">Clean, modern design that feels like a polished school portal.</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-semibold text-slate-900">Secure login entry</p>
                        <p class="mt-2 text-sm text-slate-600">Integrated login modal keeps the public site and auth experience seamless.</p>
                    </div>
                </div>
            </div>
            <div class="mt-12 lg:mt-0 lg:max-w-lg">
                <div class="relative overflow-hidden rounded-[2rem] bg-primary px-8 py-10 text-white shadow-soft">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(255,255,255,0.15),_transparent_40%)]"></div>
                    <div class="relative space-y-5">
                        <p class="text-sm uppercase tracking-[0.35em] text-slate-200">Portal Preview</p>
                        <h2 class="text-3xl font-semibold">Login Portal</h2>
                        <p class="text-slate-100">Access dashboards for admin, tutor, and siswa directly from a professional landing page.</p>
                        <div class="grid gap-3 rounded-3xl bg-white/10 p-4 text-sm text-slate-100">
                            <div class="flex items-center justify-between">LMS Portal<span>Siap</span></div>
                            <div class="flex items-center justify-between">CBT Portal<span>Siap</span></div>
                            <div class="flex items-center justify-between">Modul Belajar<span>Sedang Dikembangkan</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="mx-auto max-w-7xl px-6 py-20">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">Tentang LMS</p>
                <h2 class="mt-4 text-3xl font-bold text-slate-950">Platform pembelajaran digital untuk sekolah modern.</h2>
                <p class="mt-6 text-base leading-8 text-slate-600">PKBM LMS + CBT adalah fondasi website sekolah serta portal autentikasi yang dirancang untuk siswa, tutor, dan admin. Tampilan profesional membuat sistem terasa seperti produk digital siap pakai.</p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="font-semibold text-slate-900">Responsif</h3>
                    <p class="mt-2 text-sm text-slate-600">Tampilan bekerja baik di desktop maupun perangkat mobile.</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="font-semibold text-slate-900">Ringan</h3>
                    <p class="mt-2 text-sm text-slate-600">Desain sederhana namun elegan, tanpa beban fitur berlebih.</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="font-semibold text-slate-900">Pengumuman</h3>
                    <p class="mt-2 text-sm text-slate-600">Area informasi publik untuk berita dan update sekolah.</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="font-semibold text-slate-900">Akses Portal</h3>
                    <p class="mt-2 text-sm text-slate-600">Satu pintu masuk untuk semua peran pengguna.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">Fitur Utama</p>
                <h2 class="mt-4 text-3xl font-semibold text-slate-950">Sistem mendasar untuk LMS, CBT, dan portal sekolah.</h2>
            </div>
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <p class="font-semibold text-slate-900">LMS</p>
                    <p class="mt-3 text-sm text-slate-600">Struktur pembelajaran berbasis modul untuk siswa dan tutor.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <p class="font-semibold text-slate-900">CBT</p>
                    <p class="mt-3 text-sm text-slate-600">Portal ujian dengan antarmuka profesional dan terpusat.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <p class="font-semibold text-slate-900">Modul Belajar</p>
                    <p class="mt-3 text-sm text-slate-600">Placeholder learning module paths yang sedang dikembangkan.</p>
                    <span class="mt-4 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Sedang Dikembangkan</span>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <p class="font-semibold text-slate-900">Video Pembelajaran</p>
                    <p class="mt-3 text-sm text-slate-600">Support area untuk materi video yang akan datang.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <p class="font-semibold text-slate-900">Tugas</p>
                    <p class="mt-3 text-sm text-slate-600">Fitur tugas dengan alur kerja yang akan dibangun di fase selanjutnya.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <p class="font-semibold text-slate-900">Quiz</p>
                    <p class="mt-3 text-sm text-slate-600">Kerangka quiz untuk masa depan, ditandai placeholder saat ini.</p>
                    <span class="mt-4 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Sedang Dikembangkan</span>
                </div>
            </div>
        </div>
    </section>

    <section id="flow" class="mx-auto max-w-7xl px-6 py-20">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">Learning Flow</p>
            <h2 class="mt-4 text-3xl font-semibold text-slate-950">Alur belajar yang terstruktur.</h2>
        </div>
        <div class="mt-12 grid gap-6 lg:grid-cols-5">
            @foreach(['Materi','Video','Tugas','Quiz','Refleksi'] as $item)
                <div class="rounded-3xl border border-slate-200 bg-white p-6 text-center shadow-sm">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white">{{ substr($item,0,1) }}</div>
                    <h3 class="mt-5 font-semibold text-slate-900">{{ $item }}</h3>
                    <p class="mt-3 text-sm text-slate-600">Langkah dasar untuk pengembangan pembelajaran.</p>
                </div>
            @endforeach
        </div>
    </section>

    <section id="portal" class="bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">Akses Portal</p>
                <h2 class="mt-4 text-3xl font-semibold text-slate-950">Portal untuk admin, tutor, dan siswa.</h2>
            </div>
            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <p class="font-semibold text-slate-900">Admin Portal</p>
                    <p class="mt-3 text-sm text-slate-600">Manajemen konten, pengguna, dan laporan yang akan datang.</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <p class="font-semibold text-slate-900">Tutor Portal</p>
                    <p class="mt-3 text-sm text-slate-600">Akses kontrol pembelajaran dan materi tutor.</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <p class="font-semibold text-slate-900">Siswa Portal</p>
                    <p class="mt-3 text-sm text-slate-600">Ruang belajar siswa dengan progress tracking placeholder.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="announcements" class="mx-auto max-w-7xl px-6 py-20">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">Pengumuman</p>
            <h2 class="mt-4 text-3xl font-semibold text-slate-950">Informasi penting untuk komunitas sekolah.</h2>
        </div>
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="font-semibold text-slate-900">Pendaftaran Semester Baru</p>
                <p class="mt-3 text-sm text-slate-600">Info pendaftaran dan jadwal semester akan diumumkan nanti.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="font-semibold text-slate-900">Pelatihan Tutor</p>
                <p class="mt-3 text-sm text-slate-600">Tutorial pengelolaan konten dan platform tutor akan hadir segera.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="font-semibold text-slate-900">Update Sistem</p>
                <p class="mt-3 text-sm text-slate-600">Fitur baru akan terus dikembangkan, berikut roadmap kami.</p>
            </div>
        </div>
    </section>
@endsection
