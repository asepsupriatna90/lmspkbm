@extends('website::layouts.website')

@section('content')
    <section class="mx-auto max-w-6xl px-6 py-24">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.4em] text-primary">Features</p>
            <h1 class="mt-4 text-4xl font-semibold text-slate-950">Fitur Publik dan Portal Inti</h1>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-slate-600">Halaman ini menampilkan fitur utama dalam platform PKBM LMS + CBT hari ini beserta placeholder untuk pengembangan selanjutnya.</p>
        </div>
        <div class="mt-16 grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Landing Page</h2>
                <p class="mt-4 text-sm text-slate-600">Halaman depan profesional untuk memperkenalkan sekolah dan portal digital.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Login Portal</h2>
                <p class="mt-4 text-sm text-slate-600">Login modal terintegrasi yang menjaga branding publik tetap bersih.</p>
            </div>
            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Modul Belajar</h2>
                <p class="mt-4 text-sm text-slate-600">Placeholder modul pembelajaran, dikembangkan di fase berikutnya.</p>
            </div>
            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Quiz & CBT</h2>
                <p class="mt-4 text-sm text-slate-600">Ilustrasi fitur ujian berbasis CBT sebagai bagian dari rencana roadmap.</p>
            </div>
        </div>
    </section>
@endsection
