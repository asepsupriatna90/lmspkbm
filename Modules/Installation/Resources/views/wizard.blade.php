@extends('layouts.guest')

@section('title', 'Setup Instalasi')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Setup Instalasi PKBM</h1>
            <p class="text-muted">Lengkapi informasi aplikasi, database, dan akun admin untuk memulai.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('installation.wizard.store') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Aplikasi</label>
                    <input type="text" name="app_name" value="{{ old('app_name') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">URL Aplikasi</label>
                    <input type="url" name="app_url" value="{{ old('app_url', config('app.url')) }}" class="form-control" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Timezone</label>
                        <input type="text" name="app_timezone" value="{{ old('app_timezone', config('app.timezone')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bahasa Default</label>
                        <input type="text" name="app_locale" value="{{ old('app_locale', config('app.locale')) }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Institusi</label>
                    <input type="text" name="institution_name" value="{{ old('institution_name') }}" class="form-control" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Institusi</label>
                        <input type="email" name="school_email" value="{{ old('school_email') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="school_phone" value="{{ old('school_phone') }}" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kota</label>
                        <input type="text" name="school_city" value="{{ old('school_city') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Provinsi</label>
                        <input type="text" name="school_province" value="{{ old('school_province') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="school_postal_code" value="{{ old('school_postal_code') }}" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Sekolah</label>
                    <textarea name="school_address" rows="2" class="form-control">{{ old('school_address') }}</textarea>
                </div>

                <hr>
                <h2 class="h5 mb-3">Konfigurasi Database</h2>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Host Database</label>
                        <input type="text" name="db_host" value="{{ old('db_host', env('DB_HOST', '127.0.0.1')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Port Database</label>
                        <input type="text" name="db_port" value="{{ old('db_port', env('DB_PORT', '3306')) }}" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Database</label>
                        <input type="text" name="db_database" value="{{ old('db_database', env('DB_DATABASE')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username Database</label>
                        <input type="text" name="db_username" value="{{ old('db_username', env('DB_USERNAME')) }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Database</label>
                    <input type="password" name="db_password" class="form-control">
                </div>

                <hr>
                <h2 class="h5 mb-3">Akun Admin</h2>

                <div class="mb-3">
                    <label class="form-label">Nama Admin</label>
                    <input type="text" name="admin_name" value="{{ old('admin_name') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Admin</label>
                    <input type="email" name="admin_email" value="{{ old('admin_email') }}" class="form-control" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="admin_password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="admin_password_confirmation" class="form-control" required>
                    </div>
                </div>

                <hr>
                <h2 class="h5 mb-3">Branding & Lisensi</h2>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Logo Sekolah</label>
                        <input type="file" name="school_logo" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Favicon</label>
                        <input type="file" name="school_favicon" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Unggah Lisensi Premium (opsional)</label>
                    <input type="file" name="license_file" class="form-control">
                    <div class="form-text">Biarkan kosong untuk menggunakan mode Free default.</div>
                </div>

                <div class="alert alert-info">
                    <strong>Catatan:</strong> Setelah instalasi, aplikasi akan berjalan di mode FREE tanpa periode trial. Fitur premium hanya aktif jika lisensi .lic valid diunggah.
                </div>

                <button type="submit" class="btn btn-primary w-100">Selesaikan Instalasi</button>
            </form>
        </div>
    </div>
@endsection
