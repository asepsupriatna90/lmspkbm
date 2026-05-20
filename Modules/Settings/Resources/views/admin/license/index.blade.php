@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <x-page-header
        title="License Management"
        subtitle="Kelola aktivasi license dan pantau batas fitur paket."
    />

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <x-card>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Status</h3>
            <p class="mt-2 text-xl font-bold text-slate-900">
                @if($license)
                    {{ strtoupper($license->status) }}
                @else
                    FREE MODE
                @endif
            </p>
            <p class="mt-2 text-sm text-slate-600">{{ $validation['reason'] ?? 'valid' }}</p>
        </x-card>

        <x-card>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Plan</h3>
            <p class="mt-2 text-xl font-bold text-slate-900">{{ optional(optional($license)->plan)->name ?? 'Free' }}</p>
            <p class="mt-2 text-sm text-slate-600">Domain: {{ $license->domain ?? request()->getHost() }}</p>
        </x-card>

        <x-card>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Expired At</h3>
            <p class="mt-2 text-xl font-bold text-slate-900">{{ optional(optional($license)->expires_at)->format('d M Y') ?? '-' }}</p>
            <p class="mt-2 text-sm text-slate-600">Key: {{ $license->license_key ?? '-' }}</p>
        </x-card>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card>
            <h3 class="text-lg font-semibold text-slate-900">Upload License</h3>
            <p class="mt-2 text-sm text-slate-600">Unggah file license JSON yang sesuai dengan domain saat ini.</p>

            <form action="{{ route('settings.license.upload') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <x-form-input name="license_file" type="file" label="File License" accept=".json,.lic,.txt" />
                <x-button type="submit">Upload License</x-button>
            </form>
        </x-card>

        <x-card>
            <h3 class="text-lg font-semibold text-slate-900">Usage Limits</h3>
            <div class="mt-4 space-y-4 text-sm">
                <div>
                    <p class="font-medium text-slate-700">Siswa</p>
                    <x-progress-bar :value="$usage['students']" :max="optional(optional($license)->plan)->max_students ?? 50" />
                </div>
                <div>
                    <p class="font-medium text-slate-700">Tutor</p>
                    <x-progress-bar :value="$usage['tutors']" :max="optional(optional($license)->plan)->max_tutors ?? 1" />
                </div>
                <div>
                    <p class="font-medium text-slate-700">Kelas</p>
                    <x-progress-bar :value="$usage['classes']" :max="optional(optional($license)->plan)->max_classes ?? 5" />
                </div>
            </div>

            @if($license)
                <form action="{{ route('settings.license.deactivate') }}" method="POST" class="mt-6" onsubmit="return confirm('Nonaktifkan license ini?');">
                    @csrf
                    <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Deactivate License</button>
                </form>
            @endif
        </x-card>
    </div>
</div>
@endsection
