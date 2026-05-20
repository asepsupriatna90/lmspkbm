@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="glass-panel rounded-[2rem] p-8 shadow-2xl sm:p-10">
    <div class="text-center">
        <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-lg">
            <i class="fas fa-graduation-cap text-xl"></i>
        </div>
        <h1 class="text-3xl font-semibold text-slate-900">Masuk</h1>
        <p class="mt-2 text-sm text-slate-600">Akses panel PKBM Smart Learning Platform</p>
    </div>

    @if ($errors->any())
        <div class="mt-8 rounded-3xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <div class="font-semibold">Login Gagal</div>
            <p class="mt-1">{{ $errors->first() }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <div class="mt-2 relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <i class="fas fa-envelope"></i>
                </span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@email.com"
                    class="w-full rounded-3xl border border-slate-200 bg-white py-3 pl-12 pr-4 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-200"
                >
            </div>
            @error('email')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <div class="mt-2 relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <i class="fas fa-lock"></i>
                </span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full rounded-3xl border border-slate-200 bg-white py-3 pl-12 pr-4 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-200"
                >
            </div>
            @error('password')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="inline-flex w-full items-center justify-center rounded-3xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <i class="fas fa-sign-in-alt mr-2"></i> Masuk ke Sistem
        </button>
    </form>

    <div class="mt-8 flex items-center gap-3 text-xs text-slate-400">
        <span class="h-px flex-1 bg-slate-200"></span>
        atau
        <span class="h-px flex-1 bg-slate-200"></span>
    </div>

    <div class="mt-6 space-y-3 text-center text-sm text-slate-600">
        <p>
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Daftar sekarang</a>
        </p>
        <a href="{{ route('website.home') }}" class="inline-flex items-center justify-center gap-2 text-blue-600 transition hover:text-blue-800">
            <i class="fas fa-arrow-left"></i> Kembali ke beranda
        </a>
    </div>
</div>
@endsection
