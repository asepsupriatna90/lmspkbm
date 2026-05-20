<!doctype html>
<html lang="id" x-data="{ openMenu: false }" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $title ?? 'PKBM Smart Learning Platform — Portal Digital' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">
    <header class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('website.home') }}" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-sky-500 text-lg font-extrabold text-white">THI</div>
                <div>
                    <div class="text-sm font-bold tracking-wide text-slate-900">PKBM Tanwirul Hayat Insani</div>
                    <div class="text-xs text-slate-500">Modern Digital PKBM Ecosystem</div>
                </div>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 lg:flex">
                <a href="{{ route('website.home') }}" class="hover:text-sky-600">Home</a>
                <a href="{{ route('website.program') }}" class="hover:text-sky-600">Program</a>
                <a href="{{ route('website.articles') }}" class="hover:text-sky-600">Artikel</a>
                <a href="{{ route('website.announcements') }}" class="hover:text-sky-600">Pengumuman</a>
                <a href="{{ route('website.gallery') }}" class="hover:text-sky-600">Galeri</a>
                <a href="{{ route('website.about') }}" class="hover:text-sky-600">Tentang</a>
                <a href="{{ route('website.contact') }}" class="hover:text-sky-600">Kontak</a>
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <a href="{{ route('login') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-sky-500 hover:text-sky-600">Login</a>
                <a href="{{ route('register') }}" class="rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-600">Register</a>
            </div>

            <button type="button" class="inline-flex rounded-full border border-slate-200 p-2 text-slate-700 lg:hidden" @click="openMenu = !openMenu" aria-label="Toggle menu">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div x-cloak x-show="openMenu" class="border-t border-slate-200 bg-white lg:hidden">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 text-sm font-medium text-slate-600 sm:px-6 lg:px-8">
                <a href="{{ route('website.home') }}">Home</a>
                <a href="{{ route('website.program') }}">Program</a>
                <a href="{{ route('website.articles') }}">Artikel</a>
                <a href="{{ route('website.announcements') }}">Pengumuman</a>
                <a href="{{ route('website.gallery') }}">Galeri</a>
                <a href="{{ route('website.about') }}">Tentang</a>
                <a href="{{ route('website.contact') }}">Kontak</a>
                <div class="flex gap-3 pt-2">
                    <a href="{{ route('login') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Login</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold text-white">Register</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
            <div>
                <p class="text-base font-bold text-slate-900">PKBM Smart Learning Platform</p>
                <p class="mt-3 text-sm leading-6 text-slate-600">Portal edukasi digital untuk LMS, CBT, dan informasi publik sekolah.</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-900">Quick Links</p>
                <div class="mt-3 flex flex-col gap-2 text-sm text-slate-600">
                    <a href="{{ route('website.program') }}">Program</a>
                    <a href="{{ route('website.articles') }}">Artikel</a>
                    <a href="{{ route('website.announcements') }}">Pengumuman</a>
                    <a href="{{ route('website.gallery') }}">Galeri</a>
                </div>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-900">Portal</p>
                <div class="mt-3 flex flex-col gap-2 text-sm text-slate-600">
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                    <a href="{{ route('tutor.dashboard') }}">Tutor</a>
                    <a href="{{ route('siswa.dashboard') }}">Siswa</a>
                </div>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-900">Kontak</p>
                <p class="mt-3 text-sm text-slate-600">info@pkbmslp.example</p>
                <p class="mt-1 text-sm text-slate-600">+62 812 3456 7890</p>
            </div>
        </div>
    </footer>
</body>
</html>

