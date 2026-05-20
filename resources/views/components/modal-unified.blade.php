{{-- ================================================================
    MODAL COMPONENT — Unified Modal Dialog
    
    Usage:
    <x-modal id="confirmModal" title="Konfirmasi Aksi">
        <p>Apakah Anda yakin?</p>
        
        <x-slot:footer>
            <x-button variant="ghost" @click="close()">Batal</x-button>
            <x-button variant="danger" @click="confirm()">Hapus</x-button>
        </x-slot:footer>
    </x-modal>
    
    Then trigger with: Alpine or JavaScript
    ================================================================ --}}

@props([
    'id' => 'modal-' . uniqid(),
    'title' => null,
    'size' => 'md',             // sm|md|lg|xl|full
    'backdrop' => 'blur',       // blur|dark|none
    'closeButton' => true,
    'footer' => null,
])

@php
    $sizeMap = [
        'sm' => 'w-25',
        'md' => 'w-50',
        'lg' => 'w-75',
        'xl' => 'w-100',
        'full' => 'w-100',
    ];
    $sizeClass = $sizeMap[$size] ?? $sizeMap['md'];

    $backdropMap = [
        'blur' => 'bg-dark bg-opacity-50',
        'dark' => 'bg-dark bg-opacity-75',
        'none' => 'bg-transparent',
    ];
    $backdropClass = $backdropMap[$backdrop] ?? $backdropMap['blur'];
@endphp

<div
    x-data="{ open: false }"
    @keydown.escape.window="if (open) open = false"
    class="modal-container"
>
    {{-- Backdrop --}}
    <div
        x-show="open"
        x-transition.opacity
        @click="open = false"
        class="fixed inset-0 z-50 {{ $backdropClass }} transition-all"
    ></div>

    {{-- Modal Dialog --}}
    <div
        x-show="open"
        x-transition
        class="fixed inset-0 z-50 d-flex align-items-center justify-content-center p-4"
    >
        <div
            @click.stop
            class="{{ $sizeClass }} bg-white rounded shadow fade-in"
            style="max-width: 100%;"
        >
            {{-- Header --}}
            <div class="d-flex align-items-center justify-content-between px-3 py-3 border-bottom">
                @if($title)
                    <h2 class="h5 text-dark">{{ $title }}</h2>
                @endif

                @if($closeButton)
                    <button
                        type="button"
                        @click="open = false"
                        class="btn-close"
                        aria-label="Tutup modal"
                    >
                    </button>
                @endif
            </div>

            {{-- Body --}}
            <div class="px-3 py-4" style="max-height:24rem; overflow-y:auto;">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @if($footer || $slot->isEmpty())
                <div class="d-flex align-items-center justify-content-end gap-3 px-3 py-3 border-top bg-light">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>

    {{-- Trigger Slot (for opening button) --}}
    @isset($trigger)
        <div @click="open = !open">
            {{ $trigger }}
        </div>
    @endisset
</div>

{{-- JavaScript Helper --}}
<script>
    window.openModal = function(id) {
        const modal = document.querySelector(`[data-modal-id="${id}"]`);
        if (modal) modal.querySelector('[x-data]').__x.$data.open = true;
    };
    window.closeModal = function(id) {
        const modal = document.querySelector(`[data-modal-id="${id}"]`);
        if (modal) modal.querySelector('[x-data]').__x.$data.open = false;
    };
</script>
