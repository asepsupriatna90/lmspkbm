<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'PKBM Smart Learning Platform') }}</title>
    @stack('styles')
</head>
<body class="h-full bg-light" x-data="{ sidebarOpen: false }">
    <div class="d-flex" style="min-height:100vh;">
        <aside class="flex-shrink-0" style="width:260px;">
            @includeWhen(View::exists('components.sidebar-dynamic'), 'components.sidebar-dynamic')
            @includeWhen(!View::exists('components.sidebar-dynamic'), 'components.sidebar')
        </aside>

        <div class="flex-grow-1">
            @include('components.navbar', ['title' => $pageTitle ?? ($title ?? 'Dashboard')])

            <main class="p-3">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
{{--
    UNIFIED APPLICATION LAYOUT
    
    This is the main layout for authenticated users.
    Role-specific UI (navbar, sidebar) is determined dynamically based on user->role.
    
    Sections available:
    - navbar: Override with custom navbar component
    - sidebar: Override with custom sidebar component
    - breadcrumb: Add breadcrumb navigation
    - flash: Add flash message component
    - loading: Add loading state
    - content: Main page content
    
    Usage in child views:
    @extends('layouts.app')
    
    @section('content')
        Page content here
    @endsection
--}}

@extends('layouts.master')

@section('navbar')
    @component('components.' . Layout::getNavbarComponent())
        {{ $slot ?? '' }}
    @endcomponent
@endsection

@section('sidebar')
    @component('components.' . Layout::getSidebarComponent())
        {{ $slot ?? '' }}
    @endcomponent
@endsection

