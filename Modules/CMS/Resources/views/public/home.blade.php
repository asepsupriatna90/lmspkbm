@extends('cms::layouts.public')

@section('content')
@php
    $heroHeadline = $heroBanner->title ?? 'Modern Digital PKBM Ecosystem';
    $heroSubheadline = $heroBanner->description ?? 'Portal edukasi modern untuk LMS, CBT, dan informasi publik PKBM Smart Learning Platform.';
@endphp

<section class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="badge bg-sky-100 text-sky-700 text-uppercase small">PKBM Smart Learning Platform</span>
                <h1 class="mt-3 display-5 fw-bold">{{ $heroHeadline }}</h1>
                <p class="lead text-muted">{{ $heroSubheadline }}</p>

                <div class="mt-4 d-flex flex-wrap">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg rounded-pill me-2">Login Pembelajaran</a>
                    <a href="{{ route('website.program') }}" class="btn btn-outline-secondary btn-lg rounded-pill">Lihat Program</a>
                </div>

                <div class="mt-4 row g-3">
                    <div class="col-sm-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <p class="small text-muted mb-1">Total Siswa</p>
                                <p class="h4 mb-0">{{ number_format($stats['students']) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <p class="small text-muted mb-1">Tutor</p>
                                <p class="h4 mb-0">{{ number_format($stats['tutors']) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <p class="small text-muted mb-1">Modul</p>
                                <p class="h4 mb-0">{{ number_format($stats['modules']) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm rounded-4">
                    <div class="card-body bg-dark text-white rounded-3">
                        <div class="d-flex justify-content-between small text-muted">
                            <span>LMS Preview</span>
                            <span>Online</span>
                        </div>
                        <div class="mt-4 row g-3">
                            <div class="col-sm-6">
                                <div class="bg-white-10 p-3 rounded-3 text-white">
                                    <p class="small text-white-50 mb-1">Progress</p>
                                    <p class="h3 mb-2">78%</p>
                                    <div class="progress" style="height:8px;">
                                        <div class="progress-bar bg-info" role="progressbar" style="width:80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="bg-white-10 p-3 rounded-3 text-white">
                                    <p class="small text-white-50 mb-1">CBT</p>
                                    <p class="h3 mb-2">Siap</p>
                                    <p class="small text-white-50">Token, timer, dan grading otomatis.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-3">
                        <div class="row g-3">
                            @foreach($quickAccess->take(3) as $item)
                                <div class="col-sm-4">
                                    <div class="card h-100 border-0 bg-light p-3">
                                        <p class="small fw-semibold mb-1">{{ $item['title'] }}</p>
                                        <p class="small text-muted mb-0">{{ $item['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        @foreach($quickAccess as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-center bg-sky-100 rounded-3 mb-3" style="width:48px;height:48px;">
                            •
                        </div>
                        <h3 class="h6 fw-semibold">{{ $item['title'] }}</h3>
                        <p class="small text-muted">{{ $item['description'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section id="program" class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <p class="small text-uppercase text-sky-700 fw-semibold">Program PKBM</p>
                <h2 class="mt-2 h3 fw-bold text-dark">Program Paket A, B, dan C yang siap dikembangkan bersama CMS.</h2>
                <p class="mt-2 text-muted">Setiap program dapat diperluas menjadi halaman CMS mandiri di fase berikutnya.</p>
            </div>
        </div>
        <div class="row g-4 mt-4">
            @foreach($programCards as $program)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-img-top" style="height:176px; background:linear-gradient(180deg,#e6f6ff 0,#fff 100%);"></div>
                        <div class="card-body">
                            <h3 class="h6 fw-semibold">{{ $program['title'] }}</h3>
                            <p class="small text-muted">{{ $program['description'] }}</p>
                            <a href="{{ route('website.program') }}" class="stretched-link small">Detail Program</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="features" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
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

<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <p class="small text-uppercase text-info fw-semibold">LMS Preview</p>
                <h3 class="mt-2 h4 fw-bold">Dashboard pembelajaran yang modern.</h3>
                <div class="mt-3 bg-white-10 p-3 rounded-3">
                    <div class="row g-3">
                        <div class="col-sm-4 text-center">Modul</div>
                        <div class="col-sm-4 text-center">Materi</div>
                        <div class="col-sm-4 text-center">Tugas</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <p class="small text-uppercase text-teal-300 fw-semibold">CBT Preview</p>
                <h3 class="mt-2 h4 fw-bold">Ujian online, token, timer, dan monitoring.</h3>
                <div class="mt-3 bg-white-10 p-3 rounded-3">
                    <div class="d-flex align-items-center justify-content-between bg-white-10 p-3 rounded-3">
                        <span>Timer Ujian</span>
                        <span class="fw-bold">01:15:20</span>
                    </div>
                    <div class="mt-3 bg-white-10 p-3 rounded-3">Soal / Monitoring / Token System</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <p class="small text-uppercase text-sky-700 fw-semibold">Artikel Terbaru</p>
            <div class="mt-3">
                @forelse($featuredPosts as $post)
                    <a href="{{ route('website.article.show', $post->slug) }}" class="card mb-3 text-decoration-none">
                        <div class="row g-0 align-items-center">
                            <div class="col-12">
                                <div class="card-body">
                                    <p class="small text-uppercase text-sky-600 mb-1">{{ $post->category->name ?? 'Artikel' }}</p>
                                    <h3 class="h6 mb-1 text-dark">{{ $post->title }}</h3>
                                    <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($post->excerpt, 140) }}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="card border-dashed p-3 text-muted">Belum ada artikel publik.</div>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <p class="small text-uppercase text-teal-700 fw-semibold">Pengumuman Terbaru</p>
            <div class="mt-3">
                @forelse($latestAnnouncements as $announcement)
                    <a href="{{ route('website.announcement.show', $announcement->id) }}" class="card mb-3 text-decoration-none">
                        <div class="card-body">
                            <p class="small text-uppercase text-teal-600 mb-1">{{ $announcement->type }}</p>
                            <h3 class="h6 mb-1 text-dark">{{ $announcement->title }}</h3>
                            <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($announcement->content, 140) }}</p>
                        </div>
                    </a>
                @empty
                    <div class="card border-dashed p-3 text-muted">Belum ada pengumuman publik.</div>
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
