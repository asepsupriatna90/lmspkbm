<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Performance optimizations -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://unpkg.com">
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="//unpkg.com">

    <title>{{ config('app.name', 'PKBM LMS + CBT') }} @hasSection('title') - @yield('title') @endif</title>

    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom Styles -->
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-transition { transition: margin-left 0.3s ease-in-out, width 0.3s ease-in-out; }
        .fade-in { animation: fadeIn 0.3s ease-in; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>

    @stack('styles')
</head>
<body class="h-full font-sans antialiased bg-gray-50 text-gray-900 {{ $bodyClass ?? '' }}">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        @hasSection('sidebar')
            @yield('sidebar')
        @else
            @if(auth()->check())
                @php
                    $role = auth()->user()->role ?? 'guest';
                @endphp

                @if($role === 'admin')
                    <x-sidebar.admin />
                @elseif($role === 'tutor')
                    <x-sidebar.tutor />
                @elseif($role === 'siswa' || $role === 'student')
                    <x-sidebar.student />
                @else
                    @php
                        $adminMenu = [
                            ['title' => 'Dashboard', 'icon' => 'fas fa-home', 'url' => route('admin.dashboard'), 'route' => 'admin.dashboard'],
                        ];
                    @endphp

                    <x-sidebar :menuItems="$adminMenu" brand="PKBM THI" />
                @endif
            @endif
        @endif

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col overflow-hidden {{ $mainClass ?? '' }}">
            {{-- Navbar --}}
            @hasSection('navbar')
                @yield('navbar')
            @endif

            {{-- Main Content Area --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                <div class="{{ $containerClass ?? 'container mx-auto px-6 py-8' }}">
                    {{-- Breadcrumb --}}
                    @hasSection('breadcrumb')
                        @yield('breadcrumb')
                    @endif

                    {{-- Flash Messages --}}
                    @hasSection('flash')
                        @yield('flash')
                    @endif

                    {{-- Page Content --}}
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Modal Container --}}
    <div id="modal-container"></div>

    {{-- Loading Overlay --}}
    @hasSection('loading')
        @yield('loading')
    @endif

    @stack('scripts')
</body>
</html>