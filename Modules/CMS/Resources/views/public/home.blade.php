@extends('cms::layouts.public')

@section('content')
@php
    $heroHeadline = $heroBanner->title ?? 'Modern Digital PKBM Ecosystem';
    $heroSubheadline = $heroBanner->description ?? 'Portal edukasi modern untuk LMS, CBT, dan informasi publik PKBM THI.';
@endphp

<section class="relative overflow-hidden bg-gradient-to-br from-sky-50 via-white to-teal-50">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-20 lg:grid-cols-2 lg:px-8 lg:py-28">
        <div class="max-w-2xl">
            <span class="inline-flex rounded-full bg-sky-100 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-sky-700">PKBM THI</span>
            <h1 class="mt-6 text-4xl font-black tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">{{ $heroHeadline }}</h1>
            <p class="mt-6 text-lg leading-8 text-slate-600">{{ $heroSubheadline }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="rounded-full bg-sky-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:bg-sky-600">Login Pembelajaran</a>
                <a href="{{ route('website.program') }}" class="rounded-full border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-sky-500 hover:text-sky-600">Lihat Program</a>
            </div>
            <div class="mt-10 grid gap-4 sm:grid-cols-3">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total Siswa</p>
                    <p class="mt-2 text-2xl font-bold text-slate-950">{{ number_format($stats['students']) }}</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Tutor</p>
                    <p class="mt-2 text-2xl font-bold text-slate-950">{{ number_format($stats['tutors']) }}</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Modul</p>
                    <p class="mt-2 text-2xl font-bold text-slate-950">{{ number_format($stats['modules']) }}</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -left-6 top-6 h-24 w-24 rounded-full bg-sky-200/40 blur-2xl"></div>
            <div class="absolute -right-6 bottom-10 h-32 w-32 rounded-full bg-teal-200/40 blur-2xl"></div>
            <div class="relative overflow-hidden rounded-[2rem] border border-white/70 bg-white p-6 shadow-2xl shadow-slate-200/50">
                <div class="rounded-[1.5rem] bg-slate-950 p-5 text-white">
                    <div class="flex items-center justify-between text-xs text-slate-300">
                        <span>LMS Preview</span>
                        <span>Online</span>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-white/10 p-4">
                            <p class="text-sm text-slate-300">Progress</p>
                            <p class="mt-2 text-3xl font-bold">78%</p>
                            <div class="mt-4 h-2 rounded-full bg-white/10">
                                <div class="h-2 w-4/5 rounded-full bg-sky-400"></div>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4">
                            <p class="text-sm text-slate-300">CBT</p>
                            <p class="mt-2 text-3xl font-bold">Siap</p>
                            <p class="mt-4 text-sm text-slate-300">Token, timer, dan grading otomatis.</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                    @foreach($quickAccess->take(3) as $item)
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-sm font-semibold text-slate-900">{{ $item['title'] }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $item['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($quickAccess as $item)
            <div class="group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-100 text-sky-600">•</div>
                <h3 class="mt-5 text-lg font-semibold text-slate-950">{{ $item['title'] }}</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $item['description'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section id="program" class="bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Program PKBM</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-950">Program Paket A, B, dan C yang siap dikembangkan bersama CMS.</h2>
            <p class="mt-4 text-slate-600">Setiap program dapat diperluas menjadi halaman CMS mandiri di fase berikutnya.</p>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach($programCards as $program)
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="h-44 bg-gradient-to-br from-sky-100 via-white to-teal-100"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-slate-950">{{ $program['title'] }}</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $program['description'] }}</p>
                        <a href="{{ route('website.program') }}" class="mt-5 inline-flex text-sm font-semibold text-sky-600">Detail Program</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Fitur Utama</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-950">Website, LMS, CBT, dan akademik dalam satu ekosistem.</h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach($features as $feature)
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <h3 class="font-semibold text-slate-950">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $feature['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Statistics</p>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Total Siswa</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ number_format($stats['students']) }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Total Tutor</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ number_format($stats['tutors']) }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Total Modul</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ number_format($stats['modules']) }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Total Ujian</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ number_format($stats['exams']) }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-950 py-20 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-300">LMS Preview</p>
                <h2 class="mt-3 text-3xl font-bold">Dashboard pembelajaran yang modern.</h2>
                <div class="mt-8 rounded-[2rem] bg-white/10 p-6 ring-1 ring-white/10">
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl bg-white/10 p-4">Modul</div>
                        <div class="rounded-2xl bg-white/10 p-4">Materi</div>
                        <div class="rounded-2xl bg-white/10 p-4">Tugas</div>
                    </div>
                </div>
            </div>
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-teal-300">CBT Preview</p>
                <h2 class="mt-3 text-3xl font-bold">Ujian online, token, timer, dan monitoring.</h2>
                <div class="mt-8 rounded-[2rem] bg-white/10 p-6 ring-1 ring-white/10">
                    <div class="flex items-center justify-between rounded-2xl bg-white/10 p-4">
                        <span>Timer Ujian</span>
                        <span class="font-bold">01:15:20</span>
                    </div>
                    <div class="mt-4 rounded-2xl bg-white/10 p-4">Soal / Monitoring / Token System</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-2">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Artikel Terbaru</p>
            <div class="mt-6 space-y-4">
                @forelse($featuredPosts as $post)
                    <a href="{{ route('website.article.show', $post->slug) }}" class="block rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-lg">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-600">{{ $post->category->name ?? 'Artikel' }}</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-950">{{ $post->title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($post->excerpt, 140) }}</p>
                    </a>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">Belum ada artikel publik.</div>
                @endforelse
            </div>
        </div>
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-teal-700">Pengumuman Terbaru</p>
            <div class="mt-6 space-y-4">
                @forelse($latestAnnouncements as $announcement)
                    <a href="{{ route('website.announcement.show', $announcement->id) }}" class="block rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-600">{{ $announcement->type }}</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-950">{{ $announcement->title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($announcement->content, 140) }}</p>
                    </a>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">Belum ada pengumuman publik.</div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Testimonial</p>
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach($testimonials as $item)
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm leading-7 text-slate-600">“{{ $item['quote'] }}”</p>
                    <div class="mt-5">
                        <p class="font-semibold text-slate-950">{{ $item['name'] }}</p>
                        <p class="text-sm text-slate-500">{{ $item['role'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-sky-600 py-20 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-[2rem] bg-white/10 p-8 ring-1 ring-white/10 lg:flex lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-100">Login CTA</p>
                <h2 class="mt-3 text-3xl font-bold">Masuk ke portal sesuai peran Anda.</h2>
                <p class="mt-3 max-w-2xl text-sky-100">Akses cepat untuk siswa, tutor, dan admin melalui portal yang terpusat.</p>
            </div>
            <div class="mt-6 flex flex-wrap gap-3 lg:mt-0">
                <a href="{{ route('siswa.dashboard') }}" class="rounded-full bg-white px-5 py-3 text-sm font-semibold text-sky-700">Login Siswa</a>
                <a href="{{ route('tutor.dashboard') }}" class="rounded-full border border-white/30 px-5 py-3 text-sm font-semibold text-white">Login Tutor</a>
                <a href="{{ route('admin.dashboard') }}" class="rounded-full border border-white/30 px-5 py-3 text-sm font-semibold text-white">Login Admin</a>
            </div>
        </div>
    </div>
</section>
@endsection
