@extends('website::layouts.website')

@section('content')
    <section class="mx-auto max-w-6xl px-6 py-24">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">About</p>
            <h1 class="mt-4 text-4xl font-semibold text-slate-950">Tentang Public Website PKBM</h1>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-600">Website ini menjadi pintu informasi resmi untuk siswa, tutor, dan orang tua. Portal login tersaji secara profesional sehingga tidak terasa seperti halaman admin biasa.</p>
        </div>
        <div class="mt-16 grid gap-8 lg:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Visi</h2>
                <p class="mt-4 text-sm text-slate-600">Membangun platform belajar yang mudah diakses dan dapat dipercaya oleh komunitas PKBM.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Misi</h2>
                <p class="mt-4 text-sm text-slate-600">Menyediakan pengalaman digital sekolah yang profesional, modern, dan ramah pengguna.</p>
            </div>
        </div>
    </section>
@endsection
