{{-- ================================================================
    SKELETON LOADER COMPONENT — Unified Loading Placeholder
    
    Usage:
    <x-skeleton-loader />
    <x-skeleton-loader type="card" count="3" />
    <x-skeleton-loader type="text" lines="4" />
    ================================================================ --}}

@props([
    'type' => 'box',            // box|card|text|table|avatar
    'count' => 1,
    'lines' => 3,
    'class' => '',
])

@if($type === 'box')
    @for($i = 0; $i < $count; $i++)
        <div class="placeholder-glow mb-4">
            <span class="placeholder col-12" style="display:block; height:3rem; border-radius:8px;"></span>
        </div>
    @endfor

@elseif($type === 'card')
    @for($i = 0; $i < $count; $i++)
        <div class="card mb-3 {{ $class }}">
            <div class="card-body">
                <div class="placeholder-glow mb-3"><span class="placeholder col-8" style="display:block; height:1.2rem;"></span></div>
                <div class="placeholder-glow">
                    <span class="placeholder col-12 mb-2" style="display:block; height:0.9rem;"></span>
                    <span class="placeholder col-10" style="display:block; height:0.9rem;"></span>
                </div>
            </div>
        </div>
    @endfor

@elseif($type === 'text')
    <div class="">
        @for($i = 0; $i < $lines; $i++)
            <div class="placeholder-glow mb-2"><span class="placeholder {{ $i === $lines - 1 ? 'col-8' : 'col-12' }}" style="display:block; height:1rem;"></span></div>
        @endfor
    </div>

@elseif($type === 'table')
    <div class="card mb-3">
        <div class="card-body">
            @for($i = 0; $i < 5; $i++)
                <div class="d-flex gap-3 mb-2">
                    <div class="flex-grow-1 placeholder-glow"><span class="placeholder col-12" style="display:block; height:0.9rem;"></span></div>
                    <div class="flex-grow-1 placeholder-glow"><span class="placeholder col-12" style="display:block; height:0.9rem;"></span></div>
                    <div style="width:25%" class="placeholder-glow"><span class="placeholder col-12" style="display:block; height:0.9rem;"></span></div>
                </div>
            @endfor
        </div>
    </div>

@elseif($type === 'avatar')
    <div class="d-flex gap-3 {{ $class }}">
        @for($i = 0; $i < $count; $i++)
            <div class="rounded-circle placeholder-glow" style="width:48px; height:48px;">
                <span class="placeholder col-12" style="display:block; height:48px; border-radius:50%;"></span>
            </div>
        @endfor
    </div>

@else
    <div class="placeholder-glow"><span class="placeholder col-12" style="display:block; height:2rem; border-radius:6px;"></span></div>
@endif
