@extends('layouts.app')

@section('title', $title ?? 'Dashboard Akademik')

@section('content')
    @php
        $overview = $overview ?? [];
        $totals = $overview['totals'] ?? [];
        $activeYear = $overview['activeYear'] ?? null;
        $activeSemester = $overview['activeSemester'] ?? null;
    @endphp

    <div class="space-y-6">
        <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-900 to-slate-800 p-8 text-white shadow-sm">
            <p class="text-sm uppercase tracking-[0.3em] text-indigo-200">Academic Core</p>
            <h1 class="mt-2 text-3xl font-semibold">Dashboard Akademik</h1>
            <p class="mt-2 text-sm text-slate-200">Fondasi struktur pendidikan yang menghubungkan LMS, CBT, CMS, dan reporting.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-3 xl:grid-cols-6">
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Tahun Aktif</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $activeYear->nama ?? 'Belum Aktif' }}</p>
            </div>
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Semester Aktif</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $activeSemester->nama ?? 'Belum Aktif' }}</p>
            </div>
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Paket</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $totals['pakets'] ?? 0 }}</p>
            </div>
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Kelas</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $totals['classes'] ?? 0 }}</p>
            </div>
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Mapel</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $totals['subjects'] ?? 0 }}</p>
            </div>
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Jadwal</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $totals['schedules'] ?? 0 }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Distribusi Paket</h2>
                <div class="mt-4 space-y-3">
                    @forelse($overview['packageDistribution'] ?? [] as $row)
                        <div class="d-flex align-items-center justify-content-between rounded bg-light px-3 py-2">
                            <span class="font-medium text-slate-700">{{ $row->nama }}</span>
                            <span class="text-sm font-semibold text-slate-900">{{ $row->classes_count }} kelas</span>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">Belum ada data paket dan kelas.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Subject Coverage</h2>
                <div class="mt-4 space-y-3">
                    @forelse($overview['subjectCoverage'] ?? [] as $row)
                        <div class="d-flex align-items-center justify-content-between rounded bg-light px-3 py-2">
                            <span class="font-medium text-slate-700">{{ $row->name }}</span>
                            <span class="text-sm font-semibold text-slate-900">{{ $row->usage_count }} relasi</span>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">Belum ada relasi mapel ke kelas.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Jadwal Hari Ini</h2>
            <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @forelse($overview['todaySchedules'] ?? [] as $schedule)
                    <div class="rounded-2xl border border-slate-200 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $schedule->subject_name ?? 'Mapel' }}</p>
                                <p class="text-sm text-slate-500">{{ $schedule->class_name ?? '-' }}</p>
                            </div>
                            <span class="rounded-full bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-700">{{ strtoupper($schedule->mode ?? 'offline') }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">{{ $schedule->start_time }} - {{ $schedule->end_time }}</p>
                        <p class="text-sm text-slate-500">Tutor: {{ $schedule->tutor_name ?? '-' }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500 md:col-span-2 xl:col-span-3">Belum ada jadwal aktif untuk hari ini.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
