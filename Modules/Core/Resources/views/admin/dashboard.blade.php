@extends('layouts.master')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-description', 'Pusat kendali operasional PKBM Tanwirul Hayat Insani')

@section('content')
@php
    $safeRoute = function ($name) {
        return \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
    };

    $stats = $dashboard['stats'] ?? [];
    $activities = $dashboard['activities'] ?? [];
    $quickActions = $dashboard['quickActions'] ?? [];
    $charts = $dashboard['charts'] ?? [];
    $academic = $dashboard['academic'] ?? [];
@endphp

<div class="space-y-8">
    <section class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-8 sm:px-8 sm:py-10">
            <div class="max-w-4xl">
                <p class="text-sm uppercase tracking-[0.35em] text-slate-400">Admin Dashboard</p>
                <h1 class="mt-3 text-3xl font-bold text-slate-900 md:text-4xl">Selamat datang, {{ auth()->user()->name ?? 'Administrator' }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-6 text-slate-600 md:text-base">
                    Ringkasan sistem dan progres pembelajaran untuk membantu Anda memantau aktivitas utama dari halaman ini.
                </p>
            </div>
        </div>
    </section>

    <section>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Statistik Sistem</h2>
                <p class="text-sm text-gray-500">Ringkasan entitas inti yang aktif di database.</p>
            </div>
            <a href="{{ $safeRoute('admin.users.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Kelola pengguna</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($stats as $stat)
                <x-statistic-card
                    :title="$stat['title']"
                    :value="$stat['value']"
                    :icon="$stat['icon']"
                    :bg-color="$stat['bgColor']"
                />
            @endforeach
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <x-chart-placeholder
            :title="$charts['learning_progress']['title'] ?? 'Progress Belajar Siswa'"
            :series-label="$charts['learning_progress']['seriesLabel'] ?? 'Selesai'"
            :labels="$charts['learning_progress']['labels'] ?? []"
            :values="$charts['learning_progress']['values'] ?? []"
            :max="$charts['learning_progress']['max'] ?? null"
            icon="fa-chart-column"
        />

        <x-chart-placeholder
            :title="$charts['lms_activity']['title'] ?? 'Aktivitas LMS Harian'"
            :series-label="$charts['lms_activity']['seriesLabel'] ?? 'Aktivitas'"
            :labels="$charts['lms_activity']['labels'] ?? []"
            :values="$charts['lms_activity']['values'] ?? []"
            :max="$charts['lms_activity']['max'] ?? null"
            icon="fa-chart-line"
        />
    </section>

    <section class="grid gap-6 xl:grid-cols-5">
        <div class="xl:col-span-3 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Aksi Cepat</h2>
                    <p class="text-sm text-slate-500">Pintasan ke pekerjaan operasional harian.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach($quickActions as $action)
                    @php $isDisabled = ($action['url'] ?? '#') === '#'; @endphp
                    @if($isDisabled)
                        <span class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4 text-sm text-slate-500">
                            <span class="block font-semibold text-slate-600">{{ $action['title'] }}</span>
                            <span class="mt-1 block">{{ $action['description'] }}</span>
                        </span>
                    @else
                        <a href="{{ $action['url'] }}" class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition hover:border-blue-200 hover:bg-blue-50">
                            <span class="block text-sm font-semibold text-slate-800">{{ $action['title'] }}</span>
                            <span class="mt-1 block text-xs text-slate-500">{{ $action['description'] }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="xl:col-span-2 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900">Aktivitas Terbaru</h2>
            <p class="text-sm text-slate-500">Ringkasan kejadian terakhir untuk pengambilan keputusan cepat.</p>

            <div class="mt-5 space-y-3">
                @forelse($activities as $activity)
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-800">{{ $activity['title'] ?? '-' }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $activity['description'] ?? '-' }}</p>
                        <p class="mt-2 text-[11px] uppercase tracking-[0.2em] text-slate-400">{{ $activity['time'] ?? '-' }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">
                        Belum ada aktivitas terbaru.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
