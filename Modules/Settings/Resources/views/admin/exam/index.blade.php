@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-red-900 to-red-800 rounded-3xl p-8 text-white">
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <p class="text-sm text-green-700">✓ {{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <form action="{{ route('settings.exam.update') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Durasi Ujian Default (menit)</label>
                    <input type="number" name="default_exam_duration" value="{{ $settings['default_exam_duration'] ?? 120 }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg" min="15" max="480">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nilai Kelulusan (%)</label>
                    <input type="number" name="passing_score_percentage" value="{{ $settings['passing_score_percentage'] ?? 60 }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg" min="0" max="100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Masa Berlaku Token (jam)</label>
                    <input type="number" name="token_expiration_hours" value="{{ $settings['token_expiration_hours'] ?? 24 }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg" min="1" max="72">
                </div>
            </div>

            <div class="space-y-3">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="fullscreen_mode_required" value="1" {{ ($settings['fullscreen_mode_required'] ?? false) ? 'checked' : '' }} class="w-4 h-4">
                    <span class="text-sm text-slate-700">Wajibkan mode layar penuh</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="tab_switch_detection" value="1" {{ ($settings['tab_switch_detection'] ?? false) ? 'checked' : '' }} class="w-4 h-4">
                    <span class="text-sm text-slate-700">Deteksi perpindahan tab</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="auto_submit_on_timeout" value="1" {{ ($settings['auto_submit_on_timeout'] ?? false) ? 'checked' : '' }} class="w-4 h-4">
                    <span class="text-sm text-slate-700">Kirim otomatis saat waktu habis</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Simpan</button>
                <a href="{{ route('settings.index') }}" class="px-6 py-2 border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection