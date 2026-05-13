@extends('website::layouts.website')

@section('content')
    <section class="mx-auto max-w-6xl px-6 py-24">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">Contact</p>
            <h1 class="mt-4 text-4xl font-semibold text-slate-950">Hubungi Kami</h1>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-600">Gunakan halaman ini untuk melihat info dasar kontak sekolah dan dukungan teknis pada portal PKBM.</p>
        </div>
        <div class="mt-16 grid gap-8 lg:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Alamat</h2>
                <p class="mt-4 text-sm text-slate-600">Jalan Pendidikan No. 10, Kabupaten, Provinsi.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Kontak</h2>
                <p class="mt-4 text-sm text-slate-600">Email: info@pkbm-lms.local<br>Telepon: (021) 1234 5678</p>
            </div>
        </div>
    </section>
@endsection
