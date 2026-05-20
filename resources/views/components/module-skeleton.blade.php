@extends('layouts.admin')

@section('title', $title ?? 'Skeleton')

@section('content')
@php
    $pageTitle = $title ?? 'Skeleton';
    $moduleName = $module ?? 'Module';
    $sectionName = $section ?? 'Section';
    $mode = $mode ?? 'index';
@endphp

<div class="container-fluid py-3">
    <div class="card text-white bg-dark mb-4">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                <div>
                    <small class="text-uppercase text-muted d-block">{{ $moduleName }} / {{ $sectionName }}</small>
                    <h1 class="h3 mb-1">{{ $pageTitle }}</h1>
                    <p class="small text-muted">Halaman skeleton untuk {{ strtolower($moduleName) }} {{ strtolower($sectionName) }}. Struktur ini siap dipakai untuk pengisian data dan logika pada fase berikutnya.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark">{{ strtoupper($mode) }}</span>
                    <span class="badge bg-success">UI Skeleton</span>
                </div>
            </div>
        </div>
    </div>

    @if($mode === 'index')
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="h5">Daftar {{ $pageTitle }}</h2>
                                <p class="small text-muted mb-0">Tabel placeholder tanpa data.</p>
                            </div>
                            <div class="placeholder-glow" style="width:112px;height:40px;background:#f1f3f5;border-radius:6px;"></div>
                        </div>

                        <div class="mt-4 overflow-hidden rounded border border-dashed">
                            <div class="d-flex bg-light px-3 py-2 small text-secondary text-uppercase">
                                <div class="me-3">Kolom 1</div>
                                <div class="me-3">Kolom 2</div>
                                <div class="me-3">Kolom 3</div>
                                <div class="me-3">Aksi</div>
                            </div>
                            <div class="p-4">
                                @for($i = 0; $i < 4; $i++)
                                    <div class="d-grid gap-2 rounded bg-light p-3 mb-3">
                                        <div class="placeholder-glow"><span class="placeholder col-4"></span></div>
                                        <div class="placeholder-glow"><span class="placeholder col-4"></span></div>
                                        <div class="placeholder-glow"><span class="placeholder col-4"></span></div>
                                        <div class="d-flex gap-2">
                                            <div class="placeholder" style="width:64px;height:32px;background:#e9ecef;border-radius:6px;"></div>
                                            <div class="placeholder" style="width:64px;height:32px;background:#e9ecef;border-radius:6px;"></div>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="h5">Ringkasan</h2>
                        <div class="mt-3">
                            <div class="rounded p-3 bg-light mb-3">
                                <div class="placeholder col-6 mb-2"></div>
                                <div class="placeholder col-4"></div>
                            </div>
                            <div class="p-3 bg-light rounded mb-3">
                                <div class="placeholder col-6 mb-2"></div>
                                <div class="placeholder col-4"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @elseif($mode === 'create' || $mode === 'edit')
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h5">Form {{ $pageTitle }}</h2>
                        <p class="small text-muted mb-0">Form kosong tanpa validasi atau penyimpanan data.</p>
                    </div>
                    <div class="placeholder" style="width:96px;height:40px;background:#f1f3f5;border-radius:6px;"></div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-2 placeholder col-6"></div>
                        <div class="p-3 bg-light rounded border border-dashed" style="min-height:44px;"></div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2 placeholder col-6"></div>
                        <div class="p-3 bg-light rounded border border-dashed" style="min-height:44px;"></div>
                    </div>
                    <div class="col-12">
                        <div class="mb-2 placeholder col-6"></div>
                        <div class="p-3 bg-light rounded border border-dashed" style="min-height:160px;"></div>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <div class="placeholder col-3"></div>
                    <div class="placeholder col-3"></div>
                </div>
            </div>
        </div>

    @elseif($mode === 'show')
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h2 class="h5">Detail {{ $pageTitle }}</h2>
                                <p class="small text-muted mb-0">Detail kosong untuk penempatan data nanti.</p>
                            </div>
                            <div class="placeholder" style="width:96px;height:40px;background:#f1f3f5;border-radius:6px;"></div>
                        </div>

                        <div class="row g-3">
                            @for($i = 0; $i < 6; $i++)
                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded">
                                        <div class="placeholder col-6 mb-2"></div>
                                        <div class="placeholder col-12"></div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="h5">Aksi</h2>
                        <div class="mt-3 d-grid gap-2">
                            <div class="placeholder" style="height:44px;background:#000;border-radius:6px;"></div>
                            <div class="placeholder" style="height:44px;background:#f1f3f5;border-radius:6px;"></div>
                            <div class="placeholder" style="height:44px;background:#f1f3f5;border-radius:6px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
