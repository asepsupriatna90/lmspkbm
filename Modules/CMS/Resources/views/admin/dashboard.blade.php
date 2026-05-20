@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="rounded bg-dark p-3 text-white shadow mb-3">
        <p class="text-sm text-uppercase text-primary">CMS Website</p>
        <h1 class="mt-3 display-6 fw-bold">Dashboard Website</h1>
        <p class="mt-3 max-w-2xl text-muted">Kelola artikel, pengumuman, kategori, halaman, banner, dan tampilan website dari satu pusat administrasi.</p>
    </div>

    <div class="row g-4 row-cols-md-3">
        <a href="{{ route('admin.cms.posts.index') }}" class="rounded border bg-white p-4 shadow-sm d-block text-decoration-none">
            <p class="text-sm text-secondary">Artikel</p>
            <p class="mt-2 text-2xl fw-bold text-dark">Kelola</p>
        </a>
        <a href="{{ route('admin.cms.announcements.index') }}" class="rounded border bg-white p-4 shadow-sm d-block text-decoration-none">
            <p class="text-sm text-secondary">Pengumuman</p>
            <p class="mt-2 text-2xl fw-bold text-dark">Kelola</p>
        </a>
        <a href="{{ route('settings.website.index') }}" class="rounded border bg-white p-4 shadow-sm d-block text-decoration-none">
            <p class="text-sm text-secondary">Tampilan Website</p>
            <p class="mt-2 text-2xl fw-bold text-dark">Pengaturan</p>
        </a>
    </div>
</div>
@endsection
