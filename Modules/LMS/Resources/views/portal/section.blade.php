@extends($layout ?? 'layouts.student')

@section('title', $title ?? 'LMS')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-white p-8 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">LMS Core</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900">{{ $headline ?? 'Sedang Dikembangkan' }}</h1>
                    <p class="mt-2 text-sm text-slate-500">{{ $message ?? 'Fitur ini sedang dihubungkan ke sistem pembelajaran utama.' }}</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-800">Sedang Dikembangkan</span>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Status</p>
                <p class="mt-3 text-2xl font-semibold text-slate-900">Sedang Dikembangkan</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Aksi</p>
                <p class="mt-3 text-2xl font-semibold text-slate-900">Tersambung ke LMS</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Akses</p>
                <p class="mt-3 text-2xl font-semibold text-slate-900">Role-based</p>
            </div>
        </div>
    </div>
@endsection
