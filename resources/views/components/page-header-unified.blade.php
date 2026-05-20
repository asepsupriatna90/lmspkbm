{{-- ================================================================
    PAGE HEADER COMPONENT — Unified Page Top Section
    
    Usage:
    <x-page-header 
        title="Daftar Siswa"
        subtitle="Kelola data siswa di institusi"
        icon="fas fa-users"
    >
        <x-button variant="primary" href="{{ route('students.create') }}">
            <i class="fas fa-plus me-2"></i>Tambah Siswa
        </x-button>
    </x-page-header>
    ================================================================ --}}

@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'breadcrumbs' => [],
    'class' => '',
])

<div {{ $attributes->merge(['class' => "mb-4 {$class}"]) }}>
    @if(!empty($breadcrumbs))
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                @foreach($breadcrumbs as $crumb)
                    <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                @endforeach
            </ol>
        </nav>
    @endif

    <div class="d-flex align-items-start justify-content-between">
        <div class="d-flex align-items-start gap-3">
            @if($icon)
                <div class="me-2">
                    <div class="d-inline-flex align-items-center justify-content-center bg-info text-white rounded p-2" style="width:48px;height:48px;">
                        <i class="{{ $icon }}"></i>
                    </div>
                </div>
            @endif

            <div>
                @if($title)
                    <h1 class="h4 mb-0">{{ $title }}</h1>
                @endif
                @if($subtitle)
                    <p class="small text-muted mb-0">{{ $subtitle }}</p>
                @endif
            </div>
        </div>

        @if($slot->isNotEmpty())
            <div class="ms-auto d-flex gap-2 align-items-center">
                {{ $slot }}
            </div>
        @endif
    </div>
</div>
