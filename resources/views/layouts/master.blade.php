<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://unpkg.com">
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="//unpkg.com">

    <title>{{ config('app.name', 'PKBM Smart Learning Platform') }}@hasSection('title') - @yield('title')@endif</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/theme.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        [x-cloak] { display: none !important; }
        .fade-in { animation: fadeIn 0.3s ease-in; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .scrollbar-thin::-webkit-scrollbar { width: 8px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.45); border-radius: 9999px; }
        .sidebar-transition { transition: transform 0.25s ease-in-out; }
    </style>

    @stack('styles')
</head>
<body class="bg-light {{ $bodyClass ?? '' }}">
    <div class="container-fluid">
        <div class="row">
            {{-- Sidebar --}}
            <aside class="col-12 col-md-3 col-lg-2 bg-white border-end vh-100 position-sticky top-0">
                @hasSection('sidebar')
                    @yield('sidebar')
                @else
                    @if(auth()->check())
                        @php
                            try {
                                echo view('components.sidebar')->render();
                            } catch (\Throwable $e) {
                                echo '<aside class="p-3"><div class="alert alert-warning mb-0">Sidebar tidak tersedia sementara.</div></aside>';
                            }
                        @endphp
                    @endif
                @endif
            </aside>

            {{-- Main Content --}}
            <main class="col-12 col-md-9 col-lg-10 p-0 {{ $mainClass ?? '' }}">
                @hasSection('navbar')
                    @yield('navbar')
                @else
                    <x-navbar />
                @endif

                <div class="container py-4">
                    @hasSection('breadcrumb')
                        @yield('breadcrumb')
                    @endif

                    @hasSection('flash')
                        @yield('flash')
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <div id="modal-container"></div>

    @hasSection('loading')
        @yield('loading')
    @endif

    <x-branding-footer />

    @stack('scripts')
</body>
</html>