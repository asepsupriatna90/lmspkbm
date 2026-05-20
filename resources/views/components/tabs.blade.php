@props([
    'tabs' => [],
    'active' => null,
])

<div class="border-bottom mb-3">
    <ul class="nav nav-tabs">
        @foreach($tabs as $tab)
            @php
                $isActive = ($active !== null && ($tab['key'] ?? null) === $active) || ($active === null && !empty($tab['active']));
            @endphp
            <li class="nav-item">
                @if(!empty($tab['route']) && \Illuminate\Support\Facades\Route::has($tab['route']))
                    <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ route($tab['route']) }}">{{ $tab['label'] ?? 'Tab' }}</a>
                @else
                    <span class="nav-link {{ $isActive ? 'active' : '' }}">{{ $tab['label'] ?? 'Tab' }}</span>
                @endif
            </li>
        @endforeach
    </ul>
</div>
