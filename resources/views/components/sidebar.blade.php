{{-- Base Sidebar Component --}}
@props([
    'brand' => 'PKBM THI',
    'brandIcon' => 'fas fa-graduation-cap',
    'brandRoute' => 'admin.dashboard',
    'bgColor' => 'bg-gray-800',
    'textColor' => 'text-white',
    'menuItems' => []
])

@php
    $activeOpenMenus = [];
    $isDisabledItem = function (array $item): bool {
        return ($item['disabled'] ?? false) || empty($item['url']) || ($item['url'] ?? '') === '#';
    };

    foreach ($menuItems as $item) {
        if (!isset($item['submenu']) || !isset($item['key'])) {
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

<aside
    x-data="{
        openMenus: @json($activeOpenMenus),
        init() {
            const saved = localStorage.getItem('sidebar-menus');
            if (saved) {
                this.openMenus = JSON.parse(saved);
            }
            @if(request()->routeIs('admin.*'))
            @foreach(array_keys($activeOpenMenus) as $menuKey)
            this.openMenus['{{ $menuKey }}'] = true;
            @endforeach
            @endif
        },
        toggleMenu(menu) {
            this.openMenus[menu] = !this.openMenus[menu];
            this.saveState();
        },
        saveState() {
            localStorage.setItem('sidebar-menus', JSON.stringify(this.openMenus));
        }
    }"
    x-init="init()"
    class="{{ $bgColor }} {{ $textColor }} w-64 min-h-screen flex flex-col shadow-lg sidebar-transition"
>
    {{-- Brand --}}
    <div class="p-4 border-b border-gray-700">
        <a href="{{ route($brandRoute) }}" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                <i class="{{ $brandIcon }} text-white"></i>
            </div>
            <span class="font-bold text-lg">{{ $brand }}</span>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
        @foreach($menuItems as $item)
            @if(isset($item['submenu']))
                {{-- Menu with submenu --}}
                <div>
                    <button @click="toggleMenu('{{ $item['key'] }}')"
                            :class="openMenus.{{ $item['key'] }} ? 'bg-gray-700' : 'hover:bg-gray-700'"
                            class="flex items-center justify-between w-full px-4 py-3 text-left rounded-lg transition-colors duration-200 text-gray-300">
                        <div class="flex items-center">
                            <i class="{{ $item['icon'] }} w-5 h-5 mr-3"></i>
                            <span>{{ $item['title'] }}</span>
                        </div>
                        <i class="fas fa-chevron-down w-4 h-4 transition-transform duration-200"
                           :class="openMenus.{{ $item['key'] }} ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="openMenus.{{ $item['key'] }}" x-transition class="ml-8 mt-2 space-y-1">
                        @foreach($item['submenu'] as $subitem)
                            @php $subitemDisabled = $isDisabledItem($subitem); @endphp
                            @if($subitemDisabled)
                                <span class="block px-4 py-2 text-sm rounded-lg transition-colors duration-200 text-gray-500 opacity-70 cursor-not-allowed">
                                    {{ $subitem['title'] }}
                                    <span class="ml-2 text-[10px] uppercase tracking-[0.2em] text-gray-500">Coming Soon</span>
                                </span>
                            @else
                                <a href="{{ $subitem['url'] }}"
                                   class="block px-4 py-2 text-sm rounded-lg transition-colors duration-200 {{ request()->routeIs($subitem['route'] ?? '') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-700' }}">
                                    {{ $subitem['title'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @else
                {{-- Single menu item --}}
                @php $itemDisabled = $isDisabledItem($item); @endphp
                @if($itemDisabled)
                    <span class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 text-gray-500 opacity-70 cursor-not-allowed">
                        <i class="{{ $item['icon'] }} w-5 h-5 mr-3"></i>
                        <span class="flex-1">{{ $item['title'] }}</span>
                        <span class="ml-2 text-[10px] uppercase tracking-[0.2em] text-gray-500">Coming Soon</span>
                    </span>
                @else
                    <a href="{{ $item['url'] }}"
                       class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 {{ request()->routeIs($item['route'] ?? '') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}"
                       >
                        <i class="{{ $item['icon'] }} w-5 h-5 mr-3"></i>
                        <span>{{ $item['title'] }}</span>
                    </a>
                @endif
            @endif
        @endforeach
    </nav>

    {{-- User Profile Section --}}
    <div class="p-4 border-t border-gray-700">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-gray-300"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name ?? 'User' }}</p>
                <p class="text-xs text-gray-400 capitalize">{{ auth()->user()->role ?? 'user' }}</p>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="flex items-center px-3 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg transition-colors duration-200 w-full">
                <i class="fas fa-sign-out-alt w-4 h-4 mr-2"></i>
                Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </div>
</aside>