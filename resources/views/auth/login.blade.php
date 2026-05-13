@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="glass-effect rounded-2xl shadow-2xl p-8 space-y-8">
    <!-- Header -->
    <div class="text-center space-y-3">
        <div class="inline-flex items-center justify-center w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full">
            <i class="fas fa-graduation-cap text-white text-lg"></i>
        </div>
        <h1 class="text-3xl font-bold text-slate-900">Masuk</h1>
        <p class="text-slate-600 text-sm">PKBM THI - Portal Edukasi Digital</p>
    </div>

    <!-- Error Message -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-red-600 mt-0.5"></i>
            <div>
                <p class="font-semibold text-red-800">Login Gagal</p>
                <p class="text-red-700 text-sm">{{ $errors->first() }}</p>
            </div>
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        
        <!-- Email -->
        <div class="space-y-2">
            <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
            <div class="relative">
                <i class="fas fa-envelope absolute left-4 top-3.5 text-slate-400"></i>
                <input 
                    id="email" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus 
                    placeholder="nama@email.com"
                    class="input-focus w-full pl-11 pr-4 py-3 border border-slate-200 rounded-lg bg-slate-50 text-slate-900 placeholder-slate-400 outline-none transition"
                >
            </div>
            @error('email')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
            <div class="relative">
                <i class="fas fa-lock absolute left-4 top-3.5 text-slate-400"></i>
                <input 
                    id="password" 
                    type="password" 
                    name="password" 
                    required 
                    placeholder="••••••••"
                    class="input-focus w-full pl-11 pr-4 py-3 border border-slate-200 rounded-lg bg-slate-50 text-slate-900 placeholder-slate-400 outline-none transition"
                >
            </div>
            @error('password')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember & Forgot -->
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input 
                    type="checkbox" 
                    name="remember" 
                    class="w-4 h-4 text-blue-600 border-slate-300 rounded cursor-pointer"
                >
                <span class="text-sm text-slate-600">Ingat saya</span>
            </label>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-primary">
            <i class="fas fa-sign-in-alt mr-2"></i> Masuk ke Sistem
        </button>
    </form>

    <!-- Divider -->
    <div class="flex items-center gap-3">
        <div class="flex-1 h-px bg-slate-200"></div>
        <span class="text-xs text-slate-500">atau</span>
        <div class="flex-1 h-px bg-slate-200"></div>
    </div>

    <!-- Links -->
    <div class="space-y-3 text-center">
        <p class="text-slate-600 text-sm">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="link-primary">Daftar sekarang</a>
        </p>
        <a href="{{ route('website.home') }}" class="inline-flex items-center gap-1 text-slate-600 hover:text-slate-900 text-sm transition">
            <i class="fas fa-arrow-left"></i> Kembali ke beranda
        </a>
    </div>
</div>
@endsection
