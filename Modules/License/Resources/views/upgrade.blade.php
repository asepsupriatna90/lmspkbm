@extends('layouts.admin')

@section('title', 'Upgrade License')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-8 text-white">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-white/20 rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">Upgrade ke Premium</h1>
                    <p class="text-blue-100 mt-1">Buka potensi penuh PKBM Smart Learning Platform</p>
                </div>
            </div>
        </div>

        {{-- Current Limits --}}
        <div class="px-6 py-6 bg-slate-50 border-b border-slate-200">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Batasan Paket Free Saat Ini</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-lg border border-slate-200">
                    <div class="text-2xl font-bold text-blue-600">{{ $currentLimits['students'] ?? 50 }}</div>
                    <div class="text-sm text-slate-600">Siswa Maksimal</div>
                </div>
                <div class="bg-white p-4 rounded-lg border border-slate-200">
                    <div class="text-2xl font-bold text-green-600">{{ $currentLimits['tutors'] ?? 10 }}</div>
                    <div class="text-sm text-slate-600">Tutor Maksimal</div>
                </div>
                <div class="bg-white p-4 rounded-lg border border-slate-200">
                    <div class="text-2xl font-bold text-purple-600">{{ $currentLimits['classes'] ?? 20 }}</div>
                    <div class="text-sm text-slate-600">Kelas Maksimal</div>
                </div>
                <div class="bg-white p-4 rounded-lg border border-slate-200">
                    <div class="text-2xl font-bold text-orange-600">{{ $currentLimits['storage_mb'] ?? 1000 }}MB</div>
                    <div class="text-sm text-slate-600">Storage Maksimal</div>
                </div>
            </div>
        </div>

        {{-- Premium Features --}}
        <div class="px-6 py-6">
            <h2 class="text-lg font-semibold text-slate-800 mb-6">Fitur Premium yang Akan Anda Dapatkan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($premiumFeatures as $key => $feature)
                    <div class="flex items-center space-x-3 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-slate-700 font-medium">{{ $feature }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- CTA --}}
        <div class="px-6 py-6 bg-slate-50 border-t border-slate-200">
            <div class="text-center">
                <h3 class="text-xl font-semibold text-slate-800 mb-2">Siap Upgrade?</h3>
                <p class="text-slate-600 mb-6">Hubungi tim PKBM SLP untuk mendapatkan license Premium dan buka semua fitur</p>

                <div class="space-y-3">
                    <a href="mailto:support@pkbm.id?subject=Upgrade%20License%20Premium&body=Halo%20tim%20PKBM,%0A%0ASaya%20ingin%20upgrade%20ke%20paket%20Premium.%0A%0ADomain:%20{{ request()->getHost() }}%0AFitur%20yang%20dibutuhkan:%20{{ $feature }}"
                       class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Hubungi Support
                    </a>

                    <p class="text-sm text-slate-500">
                        Atau kunjungi <a href="https://pkbm.id" target="_blank" class="text-blue-600 hover:underline">website resmi PKBM</a> untuk informasi lengkap
                    </p>
                </div>
            </div>
        </div>
        {{-- License Upload Form (Admin) --}}
        <div class="px-6 py-6 bg-white border-t border-slate-200">
            @if(session('success'))
                <div class="mb-4 text-green-700 bg-green-100 p-3 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 text-red-700 bg-red-100 p-3 rounded">{{ session('error') }}</div>
            @endif

            <form action="{{ route('license.activate') }}" method="post" enctype="multipart/form-data" class="max-w-xl mx-auto">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Upload file license (.lic)</label>
                    <input type="file" name="license_file" accept=".lic" required class="block w-full text-sm text-slate-600" />
                </div>
                <div class="text-center">
                    <button type="submit" class="inline-flex items-center px-5 py-2 bg-green-600 text-white rounded hover:bg-green-700">Aktivasi License</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection