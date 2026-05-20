@extends('layouts.master')

@section('title', trim(View::getSection('title') ?? 'Settings - PKBM Smart Learning Platform'))

@section('navbar')@endsection

@section('sidebar')
    <aside class="p-3">
        <div class="mb-3">
            <h2 class="h6">PKBM Smart Learning Platform</h2>
            <p class="text-muted small">Settings Panel</p>
        </div>

        <nav class="nav flex-column">
            <a href="{{ route('settings.index') }}" class="nav-link {{ request()->route()->getName() === 'settings.index' ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('settings.profile.index') }}" class="nav-link {{ str_contains(request()->url(), 'profile') ? 'active' : '' }}">Profil</a>
            <a href="{{ route('settings.users.index') }}" class="nav-link {{ str_contains(request()->url(), 'users') ? 'active' : '' }}">Pengguna & Role</a>
            <a href="{{ route('settings.website.index') }}" class="nav-link {{ str_contains(request()->url(), 'website') ? 'active' : '' }}">Website</a>
            <a href="{{ route('settings.learning.index') }}" class="nav-link {{ str_contains(request()->url(), 'learning') ? 'active' : '' }}">Pembelajaran</a>
            <a href="{{ route('settings.exam.index') }}" class="nav-link {{ str_contains(request()->url(), 'exam') ? 'active' : '' }}">Ujian (CBT)</a>
            <a href="{{ route('settings.integration.index') }}" class="nav-link {{ str_contains(request()->url(), 'integration') ? 'active' : '' }}">Integrasi</a>
            <a href="{{ route('settings.backup.index') }}" class="nav-link {{ str_contains(request()->url(), 'backup') ? 'active' : '' }}">Backup & Restore</a>
            <a href="{{ route('settings.system.index') }}" class="nav-link {{ str_contains(request()->url(), 'system') ? 'active' : '' }}">Sistem</a>
            <a href="{{ route('settings.license.index') }}" class="nav-link {{ str_contains(request()->url(), 'license') ? 'active' : '' }}">License</a>
        </nav>

        <hr class="my-3">

        <div>
            <a href="{{ route('admin.dashboard') }}" class="d-block text-muted small mb-2">← Kembali ke Dashboard</a>
            <a href="{{ route('logout') }}" class="d-block text-muted small" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
    </aside>
@endsection

@section('content')
    <div class="p-4">
        @yield('content')
    </div>
@endsection

