@extends('website::layouts.website')

@section('content')
    <section class="mx-auto max-w-6xl px-6 py-24">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">Announcements</p>
            <h1 class="mt-4 text-4xl font-semibold text-slate-950">Pengumuman Sekolah</h1>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-600">Halaman pengumuman yang berfungsi sebagai konten publik untuk memberitahukan update dan informasi penting.</p>
        </div>
        <div class="mt-16 grid gap-6 lg:grid-cols-3">
            <article class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Pendaftaran Kelas Baru</h2>
                <p class="mt-4 text-sm text-slate-600">Informasi pendaftaran dan jadwal pelatihan siswa akan diumumkan di sini.</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Roadmap Fitur</h2>
                <p class="mt-4 text-sm text-slate-600">Progress pengembangan platform akan terus dipublikasikan untuk memastikan transparansi.</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Sesi Tutor</h2>
                <p class="mt-4 text-sm text-slate-600">Pengumuman jadwal pelatihan tutor dan pembaruan materi akan ditambahkan kemudian.</p>
            </article>
        </div>
    </section>
@endsection
