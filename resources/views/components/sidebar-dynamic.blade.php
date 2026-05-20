{{-- ================================================================
    DYNAMIC SIDEBAR COMPONENT — Configuration-Driven Menu
    
    Renders sidebar menu based on:
    1. User role
    2. Feature gates (license-based)
    3. Active route highlighting
    
    No hardcoding - all menu structure comes from NavigationService
    ================================================================ --}}

@php
    $attributes = isset($attributes) ? $attributes : new \Illuminate\View\ComponentAttributeBag();
    $role = isset($role) ? $role : (auth()->check() ? auth()->user()->role : 'siswa');
    $collapsible = isset($collapsible) ? $collapsible : true;
    $menu = Navigation::getMenuForRole($role);
    $menu = Navigation::filterByFeatureGates($menu);
@endphp

<aside class="d-none d-lg-block position-fixed top-0 start-0 vh-100" style="width:16rem; background:#212529; color:#fff; overflow:auto;" :class="{'d-lg-block': sidebarOpen, 'd-lg-none': !sidebarOpen}">
    <div class="px-3 py-4">
        {{-- Logo --}}
        <div class="mb-8">
                <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white-50">
                <div class="d-flex align-items-center justify-content-center bg-primary rounded" style="width:40px;height:40px; font-weight:700; color:#fff;">
                    P
                </div>
                <span class="fw-bold fs-5 ms-2">PKBM</span>
            </a>
        </div>

        {{-- Menu --}}
        <nav class="nav flex-column">
            @foreach($menu as $item)
                @if(isset($item['submenu']) && !empty($item['submenu']))
                    {{-- Menu Group with Submenu --}}
                    <div x-data="{ open: false }" class="mb-1">
                        <button @click="open = !open" class="btn btn-toggle d-flex align-items-center justify-content-between w-100 text-start px-3 py-2 mb-1 text-muted">
                            <div class="d-flex align-items-center gap-2">
                                <i class="{{ $item['icon'] ?? 'fas fa-circle' }} me-2"></i>
                                <span>{{ $item['label'] }}</span>
                            </div>
                            <i class="fas fa-chevron-down small" :class="{ 'rotate-180': open }"></i>
                        </button>

                        <div x-show="open" x-transition class="mt-1 ms-3 ps-3 border-start">
                            @foreach($item['submenu'] as $subitem)
                                <a
                                    href="{{ route($subitem['route']) }}"
                                    class="d-flex align-items-center gap-2 px-3 py-2 rounded text-decoration-none {{ Navigation::isRouteActive($subitem['active']) ? 'bg-primary text-white' : 'text-muted' }}"
                                >
                                    <i class="fas fa-angle-right w-4 text-center"></i>
                                    <span>{{ $subitem['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- Simple Menu Item --}}
                    <a href="{{ route($item['route']) }}" class="d-flex align-items-center gap-2 px-3 py-2 rounded text-decoration-none {{ Navigation::isRouteActive($item['active']) ? 'bg-primary text-white' : 'text-muted' }}">
                        <i class="{{ $item['icon'] ?? 'fas fa-circle' }} me-2"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
    </div>

    {{-- Footer Section --}}
    <div class="position-absolute bottom-0 start-0 end-0 px-3 py-3 border-top" style="border-color:rgba(255,255,255,0.05);">
        <div class="small text-muted text-white-50">
            <p class="mb-0">{{ ucfirst(auth()->user()->role) }}</p>
            <p class="mb-0 mt-1">{{ auth()->user()->name }}</p>
        </div>
    </div>
</aside>

{{-- Mobile Sidebar (shown on small screens) --}}
<div x-show="sidebarOpen" class="d-lg-none position-fixed top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.5); z-index:1050;" @click="sidebarOpen = false" x-transition.opacity></div>

<aside x-show="sidebarOpen" class="d-lg-none position-fixed top-0 start-0 vh-100" style="width:16rem; background:#212529; color:#fff; overflow:auto; z-index:1060;" x-transition:enter="" x-transition:leave="">
    {{-- Same menu as desktop version --}}
    <div class="px-3 py-4">
        <div class="mb-3">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white-50">
                <div class="d-flex align-items-center justify-content-center bg-primary rounded" style="width:40px;height:40px; font-weight:700; color:#fff;">
                    P
                </div>
                <span class="fw-bold fs-5 ms-2">PKBM</span>
            </a>
        </div>

        <nav class="nav flex-column">
            @foreach($menu as $item)
                @if(isset($item['submenu']) && !empty($item['submenu']))
                    <div x-data="{ open: false }" class="mb-1">
                        <button @click="open = !open" class="btn btn-toggle d-flex align-items-center justify-content-between w-100 text-start px-3 py-2 mb-1 text-muted">
                            <div class="d-flex align-items-center gap-2">
                                <i class="{{ $item['icon'] }} me-2"></i>
                                <span>{{ $item['label'] }}</span>
                            </div>
                            <i class="fas fa-chevron-down small" :class="{ 'rotate-180': open }"></i>
                        </button>

                        <div x-show="open" x-transition class="mt-1 ms-3 ps-3 border-start">
                            @foreach($item['submenu'] as $subitem)
                                <a href="{{ route($subitem['route']) }}" class="d-flex align-items-center gap-2 px-3 py-2 rounded text-decoration-none {{ Navigation::isRouteActive($subitem['active']) ? 'bg-primary text-white' : 'text-muted' }}">
                                    <i class="fas fa-angle-right me-2"></i>
                                    <span>{{ $subitem['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ route($item['route']) }}" @click="sidebarOpen = false" class="d-flex align-items-center gap-2 px-3 py-2 rounded text-decoration-none {{ Navigation::isRouteActive($item['active']) ? 'bg-primary text-white' : 'text-muted' }}">
                        <i class="{{ $item['icon'] }} me-2"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
    </div>
</aside>
