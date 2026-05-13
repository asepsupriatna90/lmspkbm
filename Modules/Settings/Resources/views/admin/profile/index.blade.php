@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-800 rounded-3xl p-8 text-white">
        <p class="text-sm font-medium text-blue-200">System Settings</p>
        <h1 class="text-3xl font-bold mt-2">{{ $title }}</h1>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
            <ul class="text-sm text-red-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <p class="text-sm text-green-700">✓ {{ session('success') }}</p>
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <form action="{{ route('settings.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Identitas PKBM Section -->
            <div>
                <h3 class="text-lg font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">Identitas PKBM</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Sekolah</label>
                        <input type="text" name="school_name" value="{{ $settings['school_name'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">NPSN</label>
                        <input type="text" name="school_npsn" value="{{ $settings['school_npsn'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Alamat</label>
                        <textarea name="school_address" rows="2" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>{{ $settings['school_address'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kota</label>
                        <input type="text" name="school_city" value="{{ $settings['school_city'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Provinsi</label>
                        <input type="text" name="school_province" value="{{ $settings['school_province'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                </div>
            </div>

            <!-- Kontak Section -->
            <div>
                <h3 class="text-lg font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">Informasi Kontak</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Telepon</label>
                        <input type="tel" name="school_phone" value="{{ $settings['school_phone'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                        <input type="email" name="school_email" value="{{ $settings['school_email'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                </div>
            </div>

            <!-- Pimpinan Section -->
            <div>
                <h3 class="text-lg font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">Pimpinan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Kepala Sekolah</label>
                        <input type="text" name="principal_name" value="{{ $settings['principal_name'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">NIP Kepala Sekolah</label>
                        <input type="text" name="principal_nip" value="{{ $settings['principal_nip'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Operator</label>
                        <input type="text" name="operator_name" value="{{ $settings['operator_name'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Telepon Operator</label>
                        <input type="tel" name="operator_phone" value="{{ $settings['operator_phone'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                </div>
            </div>

            <!-- Media Section -->
            <div>
                <h3 class="text-lg font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">Media</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Logo Sekolah</label>
                        <input type="file" name="school_logo" accept="image/*" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-slate-600 mt-1">Max 2MB, format: JPG, PNG, GIF</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Favicon</label>
                        <input type="file" name="school_favicon" accept="image/*" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-slate-600 mt-1">Max 512KB, format: JPG, PNG, ICO</p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Simpan Perubahan</button>
                <a href="{{ route('settings.index') }}" class="px-6 py-2 border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 font-medium">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
