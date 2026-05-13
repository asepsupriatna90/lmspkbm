@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-purple-900 to-purple-800 rounded-3xl p-8 text-white">
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <p class="text-sm text-green-700">✓ {{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <form action="{{ route('settings.website.update') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <h3 class="text-lg font-semibold text-slate-900 mb-4">Website Settings</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Site</label>
                        <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">URL Site</label>
                        <input type="url" name="site_url" value="{{ $settings['site_url'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi</label>
                        <textarea name="site_description" rows="3" class="w-full px-4 py-2 border border-slate-200 rounded-lg">{{ $settings['site_description'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-900 mb-4">SEO Settings</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">SEO Title</label>
                        <input type="text" name="seo_title" value="{{ $settings['seo_title'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">SEO Description</label>
                        <input type="text" name="seo_description" value="{{ $settings['seo_description'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">SEO Keywords</label>
                        <input type="text" name="seo_keywords" value="{{ $settings['seo_keywords'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Google Analytics ID</label>
                        <input type="text" name="ga_tracking_id" value="{{ $settings['ga_tracking_id'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Simpan</button>
                <a href="{{ route('settings.index') }}" class="px-6 py-2 border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
