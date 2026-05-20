@extends('layouts.master')

@section('title', 'CMS Admin')

@section('navbar')
    <nav class="navbar navbar-light bg-white border-bottom">
        <div class="container-fluid px-3">
            <span class="navbar-brand mb-0 h5">CMS Admin</span>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted">{{ auth()->user()->name ?? 'Admin' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf
                    <button class="btn btn-link text-decoration-none">Logout</button>
                </form>
            </div>
        </div>
    </nav>
@endsection

@section('sidebar')
    <aside class="p-3">
        <div class="pb-2 mb-3 border-bottom">
            <a href="{{ route('admin.dashboard') }}" class="h6 text-decoration-none">PKBM CMS</a>
        </div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.cms.index') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('admin.cms.posts.index') }}" class="nav-link">Artikel</a>
            <a href="{{ route(\Illuminate\Support\Facades\Route::has('admin.cms.announcements.index') ? 'admin.cms.announcements.index' : 'admin.cms.announcements.index') }}" class="nav-link">Pengumuman</a>
            <a href="{{ route('admin.cms.categories.index') }}" class="nav-link">Kategori</a>
            <a href="{{ route('admin.cms.pages.index') }}" class="nav-link">Halaman</a>
            <a href="{{ route('admin.cms.banners.index') }}" class="nav-link">Banner</a>
            <a href="{{ route('admin.cms.gallery.index') }}" class="nav-link">Galeri</a>
        </nav>
    </aside>
@endsection

@section('content')
    <div class="p-4">
        @if(session('success'))
            <div class="mb-3 alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="mb-3 alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
@endsection

