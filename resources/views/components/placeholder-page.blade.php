@props(['title', 'message', 'phase', 'primaryAction', 'secondaryAction'])

<div class="py-5">
    <div class="container text-center">
        {{-- Icon --}}
        <div class="mb-6">
            <svg class="bi bi-tools" width="64" height="64" fill="currentColor" viewBox="0 0 16 16" style="color:var(--bs-primary);">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
        </div>

        <h1 class="h4 fw-bold text-dark">{{ $title ?? 'Halaman Dalam Pengembangan' }}</h1>
        <p class="mt-3 text-muted">{{ $message ?? 'Fitur ini sedang dalam tahap pengembangan. Silakan kembali nanti.' }}</p>

        @if(isset($phase))
            <div class="mt-2 d-inline-flex align-items-center badge bg-light text-dark py-2 px-3">
                <strong class="me-2">Phase:</strong> {{ $phase }}
            </div>
        @endif

        {{-- Actionable CTAs --}}
        @if(isset($primaryAction) && \Illuminate\Support\Facades\Route::has($primaryAction['route']))
            <div class="mt-4">
                <a href="{{ route($primaryAction['route']) }}" class="btn btn-primary btn-lg">
                    {{ $primaryAction['label'] }}
                </a>
            </div>
        @endif

        @if(isset($secondaryAction) && \Illuminate\Support\Facades\Route::has($secondaryAction['route']))
            <div class="mt-3">
                <a href="{{ route($secondaryAction['route']) }}" class="btn btn-link">
                    {{ $secondaryAction['label'] }}
                </a>
            </div>
        @endif

        {{-- Default fallback actions --}}
        @if(!isset($primaryAction))
            <div class="mt-4">
                <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">
                    Kembali ke Dashboard
                </a>
                <p class="text-sm text-muted mt-3">Atau hubungi administrator untuk informasi lebih lanjut</p>
            </div>
        @endif
    </div>
</div>
