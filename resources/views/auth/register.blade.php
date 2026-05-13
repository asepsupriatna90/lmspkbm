@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
<div class="glass-effect rounded-2xl shadow-2xl p-8 space-y-8">
    <!-- Header -->
    <div class="text-center space-y-3">
        <div class="inline-flex items-center justify-center w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-full">
            <i class="fas fa-user-plus text-white text-lg"></i>
        </div>
        <h1 class="text-3xl font-bold text-slate-900">Daftar Akun</h1>
        <p class="text-slate-600 text-sm">Bergabunglah dengan PKBM THI - Portal Edukasi Digital</p>
    </div>

    <!-- Error Message -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-red-600 mt-0.5"></i>
            <div>
                <p class="font-semibold text-red-800">Pendaftaran Gagal</p>
                <ul class="text-red-700 text-sm space-y-1 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        
        <!-- Nama -->
        <div class="space-y-2">
            <label for="name" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
            <div class="relative">
                <i class="fas fa-user absolute left-4 top-3.5 text-slate-400"></i>
                <input 
                    id="name" 
                    type="text" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus 
                    placeholder="Nama lengkap Anda"
                    class="input-focus w-full pl-11 pr-4 py-3 border border-slate-200 rounded-lg bg-slate-50 text-slate-900 placeholder-slate-400 outline-none transition"
                >
            </div>
            @error('name')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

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
                    placeholder="Minimal 8 karakter"
                    class="input-focus w-full pl-11 pr-4 py-3 border border-slate-200 rounded-lg bg-slate-50 text-slate-900 placeholder-slate-400 outline-none transition"
                >
            </div>
            @error('password')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div class="space-y-2">
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Password</label>
            <div class="relative">
                <i class="fas fa-lock-open absolute left-4 top-3.5 text-slate-400"></i>
                <input 
                    id="password_confirmation" 
                    type="password" 
                    name="password_confirmation" 
                    required 
                    placeholder="Ulangi password Anda"
                    class="input-focus w-full pl-11 pr-4 py-3 border border-slate-200 rounded-lg bg-slate-50 text-slate-900 placeholder-slate-400 outline-none transition"
                >
            </div>
            @error('password_confirmation')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Info -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 flex items-start gap-2 text-xs text-blue-700">
            <i class="fas fa-info-circle mt-0.5 flex-shrink-0"></i>
            <span>Akun Anda akan didaftarkan sebagai siswa dengan status aktif.</span>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-primary">
            <i class="fas fa-user-check mr-2"></i> Buat Akun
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
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="link-primary">Masuk di sini</a>
        </p>
        <a href="{{ route('website.home') }}" class="inline-flex items-center gap-1 text-slate-600 hover:text-slate-900 text-sm transition">
            <i class="fas fa-arrow-left"></i> Kembali ke beranda
        </a>
    </div>
</div>
@endsection
