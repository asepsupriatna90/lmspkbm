@extends('layouts.admin')

@section('title', $title ?? 'Skeleton')

@section('content')
@php
    $pageTitle = $title ?? 'Skeleton';
    $moduleName = $module ?? 'Module';
    $sectionName = $section ?? 'Section';
    $mode = $mode ?? 'index';
@endphp

<div class="space-y-6">
    <div class="rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white shadow-lg border border-slate-700/60">
        <div class="px-6 py-6 md:px-8 md:py-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $moduleName }} / {{ $sectionName }}</p>
                    <h1 class="mt-2 text-2xl font-semibold md:text-3xl">{{ $pageTitle }}</h1>
                    <p class="mt-2 max-w-2xl text-sm text-slate-300">Halaman skeleton untuk {{ strtolower($moduleName) }} {{ strtolower($sectionName) }}. Struktur ini siap dipakai untuk pengisian data dan logika pada fase berikutnya.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white">{{ strtoupper($mode) }}</span>
                    <span class="inline-flex items-center rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-medium text-emerald-200">UI Skeleton</span>
                </div>
            </div>
        </div>
    </div>

    @if($mode === 'index')
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Daftar {{ $pageTitle }}</h2>
                        <p class="mt-1 text-sm text-slate-500">Tabel placeholder tanpa data.</p>
                    </div>
                    <div class="h-10 w-28 rounded-lg bg-slate-100"></div>
                </div>
                <div class="mt-6 overflow-hidden rounded-xl border border-dashed border-slate-200">
                    <div class="grid grid-cols-4 gap-4 bg-slate-50 px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <span>Kolom 1</span>
                        <span>Kolom 2</span>
                        <span>Kolom 3</span>
                        <span>Aksi</span>
                    </div>
                    <div class="space-y-3 p-4">
                        @for($i = 0; $i < 4; $i++)
                            <div class="grid grid-cols-4 gap-4 rounded-lg bg-slate-100/70 px-4 py-4">
                                <div class="h-4 rounded bg-slate-200"></div>
                                <div class="h-4 rounded bg-slate-200"></div>
                                <div class="h-4 rounded bg-slate-200"></div>
                                <div class="flex gap-2">
                                    <div class="h-8 w-16 rounded bg-slate-200"></div>
                                    <div class="h-8 w-16 rounded bg-slate-200"></div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Ringkasan</h2>
                <div class="mt-4 space-y-3">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <div class="h-3 w-24 rounded bg-slate-200"></div>
                        <div class="mt-3 h-8 w-20 rounded bg-slate-200"></div>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <div class="h-3 w-28 rounded bg-slate-200"></div>
                        <div class="mt-3 h-8 w-24 rounded bg-slate-200"></div>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <div class="h-3 w-32 rounded bg-slate-200"></div>
                        <div class="mt-3 h-8 w-28 rounded bg-slate-200"></div>
                    </div>
                </div>
            </div>
        </div>
    @elseif($mode === 'create' || $mode === 'edit')
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Form {{ $pageTitle }}</h2>
                    <p class="mt-1 text-sm text-slate-500">Form kosong tanpa validasi atau penyimpanan data.</p>
                </div>
                <div class="h-10 w-24 rounded-lg bg-slate-100"></div>
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                <div>
                    <div class="mb-2 h-3 w-24 rounded bg-slate-200"></div>
                    <div class="h-11 rounded-xl border border-dashed border-slate-200 bg-slate-50"></div>
                </div>
                <div>
                    <div class="mb-2 h-3 w-28 rounded bg-slate-200"></div>
                    <div class="h-11 rounded-xl border border-dashed border-slate-200 bg-slate-50"></div>
                </div>
                <div class="md:col-span-2">
                    <div class="mb-2 h-3 w-36 rounded bg-slate-200"></div>
                    <div class="h-28 rounded-xl border border-dashed border-slate-200 bg-slate-50"></div>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <div class="h-11 w-28 rounded-xl bg-slate-900"></div>
                <div class="h-11 w-28 rounded-xl bg-slate-100"></div>
            </div>
        </div>
    @elseif($mode === 'show')
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Detail {{ $pageTitle }}</h2>
                        <p class="mt-1 text-sm text-slate-500">Detail kosong untuk penempatan data nanti.</p>
                    </div>
                    <div class="h-10 w-24 rounded-lg bg-slate-100"></div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @for($i = 0; $i < 6; $i++)
                        <div class="rounded-xl bg-slate-50 p-4">
                            <div class="h-3 w-20 rounded bg-slate-200"></div>
                            <div class="mt-3 h-5 w-full rounded bg-slate-200"></div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Aksi</h2>
                <div class="mt-4 space-y-3">
                    <div class="h-11 rounded-xl bg-slate-900"></div>
                    <div class="h-11 rounded-xl bg-slate-100"></div>
                    <div class="h-11 rounded-xl bg-slate-100"></div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
