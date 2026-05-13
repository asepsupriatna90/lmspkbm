@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">
    <div class="rounded-3xl bg-slate-900 p-8 text-white shadow-lg">
        <p class="text-sm uppercase tracking-[0.3em] text-sky-300">CMS Website</p>
        <h1 class="mt-3 text-3xl font-bold">Dashboard Website</h1>
        <p class="mt-3 max-w-2xl text-slate-300">Kelola artikel, pengumuman, kategori, halaman, banner, dan tampilan website dari satu pusat administrasi.</p>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <a href="{{ route('admin.website.articles.index') }}" class="rounded-3xl border bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Artikel</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">Kelola</p>
        </a>
        <a href="{{ route('admin.website.announcements.index') }}" class="rounded-3xl border bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Pengumuman</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">Kelola</p>
        </a>
        <a href="{{ route('admin.website.settings') }}" class="rounded-3xl border bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Tampilan Website</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">Pengaturan</p>
        </a>
    </div>
</div>
@endsection
