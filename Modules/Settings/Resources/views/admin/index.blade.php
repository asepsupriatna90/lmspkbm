@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-3xl p-8 text-white">
        <p class="text-sm font-medium text-slate-300">System Management</p>
        <h1 class="text-3xl font-bold mt-2">{{ $title }}</h1>
        <p class="mt-2 text-slate-400">{{ $description }}</p>
    </div>

    <!-- Settings Menu Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <a href="{{ route('settings.profile.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border border-slate-100 hover:border-blue-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Profil</h3>
            </div>
            <p class="text-sm text-slate-600">Kelola identitas dan profil PKBM</p>
        </a>

        <!-- Users & Roles Card -->
        <a href="{{ route('settings.users.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border border-slate-100 hover:border-blue-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Pengguna & Role</h3>
            </div>
            <p class="text-sm text-slate-600">Kelola pengguna dan permission</p>
        </a>

        <!-- Website Settings Card -->
        <a href="{{ route('settings.website.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border border-slate-100 hover:border-blue-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Website</h3>
            </div>
            <p class="text-sm text-slate-600">Pengaturan website dan SEO</p>
        </a>

        <!-- Learning Settings Card -->
        <a href="{{ route('settings.learning.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border border-slate-100 hover:border-blue-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747 0-6.002-4.5-10.747-10-10.747z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Pembelajaran</h3>
            </div>
            <p class="text-sm text-slate-600">Konfigurasi LMS dan pembelajaran</p>
        </a>

        <!-- Exam Settings Card -->
        <a href="{{ route('settings.exam.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border border-slate-100 hover:border-blue-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2m4-4l2 2M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Ujian (CBT)</h3>
            </div>
            <p class="text-sm text-slate-600">Pengaturan ujian online</p>
        </a>

        <!-- Integration Card -->
        <a href="{{ route('settings.integration.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border border-slate-100 hover:border-blue-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.658 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Integrasi</h3>
            </div>
            <p class="text-sm text-slate-600">Gateway WhatsApp, Email, API</p>
        </a>

        <!-- Backup Card -->
        <a href="{{ route('settings.backup.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border border-slate-100 hover:border-blue-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 7v6m0 0v6m0-6h6m0 0h6M5 12a7 7 0 1114 0 7 7 0 01-14 0z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Backup & Restore</h3>
            </div>
            <p class="text-sm text-slate-600">Kelola backup database</p>
        </a>

        <!-- System Settings Card -->
        <a href="{{ route('settings.system.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border border-slate-100 hover:border-blue-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Sistem</h3>
            </div>
            <p class="text-sm text-slate-600">Log, cache, dan kesehatan sistem</p>
        </a>

        <!-- License Management Card -->
        <a href="{{ route('settings.license.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border border-slate-100 hover:border-blue-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 .97-.19 1.9-.53 2.75a6 6 0 11-4.22-4.22A6.01 6.01 0 0112 11zm0 0l4.24-4.24M15 8h6v6" />
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">License</h3>
            </div>
            <p class="text-sm text-slate-600">Upload, validasi domain, dan status license aktif</p>
        </a>
    </div>
</div>
@endsection
