@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">CMS Website</p>
        <h1 class="mt-4 text-3xl font-bold text-slate-950">{{ $title ?? 'Sedang Dikembangkan' }}</h1>
        <p class="mt-3 text-slate-600">Halaman ini sudah terhubung ke CMS Website module dan akan diisi pada fase berikutnya.</p>
    </div>
</div>
@endsection
