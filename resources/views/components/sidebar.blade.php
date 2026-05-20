{{-- Base Sidebar Component --}}
@php
    $attributes = $attributes ?? new \Illuminate\View\ComponentAttributeBag();
    $brand = $brand ?? 'PKBM Smart Learning Platform';
    $brandIcon = $brandIcon ?? 'fas fa-graduation-cap';
    $brandRoute = $brandRoute ?? 'admin.dashboard';
    $bgColor = $bgColor ?? 'bg-dark';
    $textColor = $textColor ?? 'text-white';
    $menuItems = $menuItems ?? [];

    $safeRoute = function (string $name): ?string {
        try {
            if (\Illuminate\Support\Facades\Route::has($name)) {
                return route($name);
            }
        } catch (\Exception $e) {
            return null;
        }

        return null;
    };

    $hasFeatureGate = class_exists(\Modules\License\Facades\FeatureGate::class);
    $featureEnabled = function (?string $feature) use ($hasFeatureGate): bool {
        if (! $feature) {
            return true;
        }

        return $hasFeatureGate ? \Modules\License\Facades\FeatureGate::check($feature) : true;
    };

    $resolveRoute = function (array $item) use ($safeRoute): ?string {
        try {
            if (! empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route'])) {
                return route($item['route']);
            }

            if (! empty($item['url'])) {
                return $item['url'];
            }
        } catch (\Exception $e) {
            return null;
        }

        return null;
    };

    $isDisabledItem = function (array $item) use ($featureEnabled): bool {
        if (! empty($item['disabled'])) {
            return true;
        }

        if (! $featureEnabled($item['feature'] ?? null)) {
            return true;
        }

        if (empty($item['route']) && empty($item['url'])) {
            return true;
        }

        if (! empty($item['route']) && ! \Illuminate\Support\Facades\Route::has($item['route'])) {
            return true;
        }

        return false;
    };

    $disabledReason = function (array $item) use ($featureEnabled): string {
        if (! empty($item['disabled'])) {
            return 'Segera';
        }

        if (! $featureEnabled($item['feature'] ?? null)) {
            return 'Premium';
        }

        return 'Tidak tersedia';
    };

    $role = auth()->check() ? auth()->user()->role : 'admin';
    $roleKey = $role === 'siswa' ? 'student' : ($role === 'pengawas' ? 'pengawas' : $role);
    $configMenu = config('navigation.' . $roleKey, []);

    if (empty($menuItems)) {
        $menuItems = $configMenu;
    }

    $activeOpenMenus = [];
    foreach ($menuItems as $item) {
        if (! isset($item['submenu']) || ! isset($item['key'])) {
            continue;
        }

        foreach ($item['submenu'] as $subitem) {
            if (request()->routeIs($subitem['route'] ?? '')) {
                $activeOpenMenus[$item['key']] = true;
                break;
            }
        }
    }
@endphp

<aside class="p-3">
    <div class="d-flex align-items-center mb-3">
        @php $brandUrl = $safeRoute($brandRoute); @endphp
        @if($brandUrl)
            <a href="{{ $brandUrl }}" class="d-flex align-items-center text-decoration-none">
        @else
            <div class="d-flex align-items-center">
        @endif
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white me-2" style="width:40px;height:40px;">
                    <i class="{{ $brandIcon }}"></i>
                </span>
                <div>
                    <div class="fw-semibold text-dark">{{ $brand }}</div>
                    <small class="text-muted">Panel {{ ucfirst($roleKey) }}</small>
                </div>
        @if($brandUrl)
            </a>
        @else
            </div>
        @endif
    </div>

    <nav class="nav flex-column">
        @foreach($menuItems as $item)
            @php
                $itemUrl = $resolveRoute($item);
                $itemDisabled = $isDisabledItem($item);
                $hasSub = isset($item['submenu']);
                $collapseId = 'sidebar-submenu-' . ($item['key'] ?? Str::slug($item['title'] ?? 'item'));
            @endphp

            @if($hasSub)
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#{{ $collapseId }}" role="button" aria-expanded="false" aria-controls="{{ $collapseId }}">
                    <span><i class="{{ $item['icon'] }} me-2"></i>{{ $item['title'] }}</span>
                    <i class="fas fa-chevron-down small"></i>
                </a>
                <div class="collapse {{ !empty($activeOpenMenus[$item['key']] ?? false) ? 'show' : '' }} ps-3" id="{{ $collapseId }}">
                    @foreach($item['submenu'] as $subitem)
                        @php
                            $subUrl = $resolveRoute($subitem);
                            $subDisabled = $isDisabledItem($subitem);
                        @endphp

                        @if($subDisabled)
                            <div class="nav-link disabled text-muted">{{ $subitem['title'] }} <span class="badge bg-secondary ms-2">{{ $disabledReason($subitem) }}</span></div>
                        @else
                            <a href="{{ $subUrl }}" class="nav-link {{ request()->routeIs($subitem['route'] ?? '') ? 'active' : '' }}">{{ $subitem['title'] }}</a>
                        @endif
                    @endforeach
                </div>
            @else
                @if($itemDisabled)
                    <div class="nav-link disabled text-muted"><i class="{{ $item['icon'] }} me-2"></i>{{ $item['title'] }} <span class="badge bg-secondary ms-2">{{ $disabledReason($item) }}</span></div>
                @else
                    <a href="{{ $itemUrl }}" class="nav-link {{ request()->routeIs($item['route'] ?? '') ? 'active' : '' }}"><i class="{{ $item['icon'] }} me-2"></i>{{ $item['title'] }}</a>
                @endif
            @endif
        @endforeach
    </nav>

    <div class="mt-4 border-top pt-3">
        <div class="d-flex align-items-center mb-2">
            <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center me-2" style="width:44px;height:44px;"><i class="fas fa-user"></i></div>
            <div>
                <div class="fw-semibold">{{ auth()->user()->name ?? 'Pengguna' }}</div>
                <small class="text-muted text-uppercase">{{ auth()->user()->role ?? 'user' }}</small>
            </div>
        </div>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-outline-secondary w-100"> <i class="fas fa-sign-out-alt me-2"></i>Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
</aside>