{{-- Base Navbar Component --}}
@props([
    'title' => 'Dashboard',
    'bgColor' => 'bg-white',
    'borderColor' => 'border-gray-200',
    'textColor' => 'text-gray-900',
    'showSearch' => true,
    'showNotifications' => true,
    'showUserMenu' => true,
    'extraActions' => []
])

<header class="{{ $bgColor }} {{ $borderColor }} border-b px-6 py-4 flex items-center justify-between shadow-sm">
    {{-- Left Section --}}
    <div class="flex items-center space-x-4">
        {{-- Mobile Menu Toggle --}}
        <button
            @click="$dispatch('toggle-sidebar')"
            class="lg:hidden p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500"
        >
            <i class="fas fa-bars"></i>
        </button>

        {{-- Page Title --}}
        <h1 class="text-xl font-semibold {{ $textColor }}">{{ $title }}</h1>
    </div>

    {{-- Right Section --}}
    <div class="flex items-center space-x-4">
        {{-- Search --}}
        @if($showSearch)
            <div class="relative">
                <input
                    type="text"
                    placeholder="Search..."
                    class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
            </div>
        @endif

        {{-- Extra Actions --}}
        @foreach($extraActions as $action)
            <button
                @click="{{ $action['onclick'] ?? '' }}"
                class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500"
                title="{{ $action['title'] ?? '' }}"
            >
                <i class="{{ $action['icon'] }}"></i>
            </button>
        @endforeach

        {{-- Notifications --}}
        @if($showNotifications)
            <div class="relative" x-data="{ open: false }">
                <button
                    @click="open = !open"
                    class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500 relative"
                >
                    <i class="fas fa-bell"></i>
                    <span class="absolute -top-1 -right-1 h-4 w-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                </button>

                <div
                    x-show="open"
                    @click.away="open = false"
                    x-transition
                    class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50"
                >
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-sm font-medium text-gray-900">Notifications</h3>
                    </div>
                    <div class="max-h-64 overflow-y-auto">
                        <div class="p-4 border-b border-gray-100 hover:bg-gray-50">
                            <p class="text-sm text-gray-900">New student enrolled</p>
                            <p class="text-xs text-gray-500">2 minutes ago</p>
                        </div>
                        <div class="p-4 border-b border-gray-100 hover:bg-gray-50">
                            <p class="text-sm text-gray-900">Assignment submitted</p>
                            <p class="text-xs text-gray-500">1 hour ago</p>
                        </div>
                        <div class="p-4 hover:bg-gray-50">
                            <p class="text-sm text-gray-900">System maintenance scheduled</p>
                            <p class="text-xs text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- User Menu --}}
        @if($showUserMenu)
            <div class="relative" x-data="{ open: false }">
                <button
                    @click="open = !open"
                    class="flex items-center space-x-2 p-2 text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500"
                >
                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-600"></i>
                    </div>
                    <span class="hidden md:block text-sm font-medium">{{ auth()->user()->name ?? 'User' }}</span>
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>

                <div
                    x-show="open"
                    @click.away="open = false"
                    x-transition
                    class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50"
                >
                    <div class="py-2">
                        <span class="block px-4 py-2 text-sm text-gray-400 cursor-not-allowed">
                            <i class="fas fa-user mr-2"></i>Profile <span class="ml-2 text-[10px] uppercase tracking-[0.2em]">Coming Soon</span>
                        </span>
                        <span class="block px-4 py-2 text-sm text-gray-400 cursor-not-allowed">
                            <i class="fas fa-cog mr-2"></i>Settings <span class="ml-2 text-[10px] uppercase tracking-[0.2em]">Coming Soon</span>
                        </span>
                        <hr class="my-1">
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</header>