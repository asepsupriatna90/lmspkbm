@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
<div class="card rounded-4 shadow-lg p-4">
    <div class="text-center mb-3">
        <div class="mx-auto mb-3 d-flex h-64px w-64px align-items-center justify-content-center rounded-circle bg-emerald-600 text-white shadow-lg" style="width:64px;height:64px;">
            <i class="fas fa-user-plus fs-4"></i>
        </div>
        <h1 class="h4 fw-semibold">Daftar Akun</h1>
        <p class="small text-muted">Bergabung dengan PKBM Smart Learning Platform</p>
    </div>

    @if ($errors->any())
        <div class="mt-8 rounded-3xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <div class="font-semibold">Pendaftaran Gagal</div>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="mt-3">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama lengkap Anda" class="form-control form-control-lg rounded-pill">
            </div>
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="form-control form-control-lg rounded-pill">
            </div>
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter" class="form-control form-control-lg rounded-pill">
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock-open"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi password Anda" class="form-control form-control-lg rounded-pill">
            </div>
            @error('password_confirmation')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="alert alert-success small mb-3">Akun Anda akan didaftarkan sebagai siswa dengan status aktif.</div>

        <button type="submit" class="btn btn-success w-100 btn-lg">
            <i class="fas fa-user-check me-2"></i> Buat Akun
        </button>
    </form>

    <div class="mt-8 flex items-center gap-3 text-xs text-slate-400">
        <span class="h-px flex-1 bg-slate-200"></span>
        atau
        <span class="h-px flex-1 bg-slate-200"></span>
    </div>

    <div class="mt-6 space-y-3 text-center text-sm text-slate-600">
        <p>
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">Masuk di sini</a>
        </p>
        <a href="{{ route('website.home') }}" class="inline-flex items-center justify-center gap-2 text-emerald-600 transition hover:text-emerald-800">
            <i class="fas fa-arrow-left"></i> Kembali ke beranda
        </a>
    </div>
</div>
@endsection
