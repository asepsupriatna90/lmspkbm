{{-- Reusable Menu Item Component --}}
@php
    $isActive = isset($active) && $active ? 'active' : '';
    $hasIcon = isset($icon) && $icon;
@endphp

<li class="nav-item {{ isset($children) && $children ? 'has-treeview' : '' }} {{ $isActive ? 'menu-open' : '' }}">
    <a href="{{ isset($url) ? $url : 'javascript:void(0)' }}" class="nav-link {{ $isActive ? 'active' : '' }}">
        @if($hasIcon)
            <i class="nav-icon {{ $icon }}"></i>
        @endif
        <p>
            {{ $label }}
            @if(isset($badge))
                <span class="right badge {{ $badge['class'] ?? 'badge-secondary' }}">{{ $badge['text'] }}</span>
            @endif
            @if(isset($children) && $children)
                <i class="right fas fa-angle-left"></i>
            @endif
        </p>
    </a>
    
    @if(isset($children) && $children)
        <ul class="nav nav-treeview">
            @foreach($children as $child)
                <li class="nav-item">
                    <a href="{{ $child['url'] ?? 'javascript:void(0)' }}" class="nav-link {{ request()->is(trim($child['url'], '/')) ? 'active' : '' }}">
                        @if(isset($child['icon']))
                            <i class="nav-icon {{ $child['icon'] }}"></i>
                        @else
                            <i class="nav-icon fas fa-circle"></i>
                        @endif
                        <p>{{ $child['label'] }}</p>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</li>
