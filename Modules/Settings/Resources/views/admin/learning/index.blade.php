@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-yellow-900 to-yellow-800 rounded-3xl p-8 text-white">
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <p class="text-sm text-green-700">✓ {{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <form action="{{ route('settings.learning.update') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Semester Default</label>
                    <select name="default_semester" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                        <option value="1" {{ ($settings['default_semester'] ?? 1) == 1 ? 'selected' : '' }}>Semester 1</option>
                        <option value="2" {{ ($settings['default_semester'] ?? 1) == 2 ? 'selected' : '' }}>Semester 2</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nilai Kelulusan Minimum</label>
                    <input type="number" name="passing_grade" value="{{ $settings['passing_grade'] ?? 70 }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg" min="0" max="100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Persentase Kehadiran Minimum</label>
                    <input type="number" name="min_attendance_percentage" value="{{ $settings['min_attendance_percentage'] ?? 80 }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg" min="0" max="100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Kualitas Video Streaming</label>
                    <select name="video_streaming_quality" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                        <option value="low" {{ ($settings['video_streaming_quality'] ?? 'auto') == 'low' ? 'selected' : '' }}>Rendah</option>
                        <option value="medium" {{ ($settings['video_streaming_quality'] ?? 'auto') == 'medium' ? 'selected' : '' }}>Sedang</option>
                        <option value="high" {{ ($settings['video_streaming_quality'] ?? 'auto') == 'high' ? 'selected' : '' }}>Tinggi</option>
                        <option value="auto" {{ ($settings['video_streaming_quality'] ?? 'auto') == 'auto' ? 'selected' : '' }}>Otomatis</option>
                    </select>
                </div>
            </div>

            <div class="space-y-3">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="sequential_learning" value="1" {{ ($settings['sequential_learning'] ?? false) ? 'checked' : '' }} class="w-4 h-4">
                    <span class="text-sm text-slate-700">Aktifkan pembelajaran berurutan</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="module_approval_required" value="1" {{ ($settings['module_approval_required'] ?? false) ? 'checked' : '' }} class="w-4 h-4">
                    <span class="text-sm text-slate-700">Persetujuan modul diperlukan</span>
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