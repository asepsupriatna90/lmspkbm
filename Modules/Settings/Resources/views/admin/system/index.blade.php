@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-orange-900 to-orange-800 rounded-3xl p-8 text-white">
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <p class="text-sm text-green-700">✓ {{ session('success') }}</p>
        </div>
    @endif

    <!-- System Info -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-slate-600">Laravel Version</p>
            <p class="text-xl font-semibold text-slate-900">{{ $systemInfo['laravel_version'] ?? 'N/A' }}</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-slate-600">PHP Version</p>
            <p class="text-xl font-semibold text-slate-900">{{ $systemInfo['php_version'] ?? 'N/A' }}</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-sm text-slate-600">Environment</p>
            <p class="text-xl font-semibold text-slate-900">{{ $systemInfo['app_environment'] ?? 'N/A' }}</p>
        </div>
    </div>

    <!-- Settings Form -->
    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <form action="{{ route('settings.system.update') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Log Level</label>
                    <select name="log_level" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                        <option value="debug">Debug</option>
                        <option value="info">Info</option>
                        <option value="warning">Warning</option>
                        <option value="error">Error</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Cache Driver</label>
                    <select name="cache_driver" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                        <option value="file">File</option>
                        <option value="redis">Redis</option>
                        <option value="database">Database</option>
                    </select>
                </div>
            </div>

            <div class="space-y-3">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="app_debug" value="1" class="w-4 h-4">
                    <span class="text-sm text-slate-700">Enable Debug Mode</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Simpan</button>
                <a href="{{ route('settings.index') }}" class="px-6 py-2 border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50">Batal</a>
            </div>
        </form>

        <div class="mt-8 pt-8 border-t border-slate-200">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Maintenance</h3>
            <div class="flex gap-3">
                <form action="{{ route('settings.system.clearCache') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 font-medium">Clear Cache</button>
                </form>
                <form action="{{ route('settings.system.clearLogs') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 font-medium">Clear Logs</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection