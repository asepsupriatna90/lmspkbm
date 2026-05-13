@extends('cms::admin.layouts.dashboard')

@section('content')
<x-page-structure
    title="Edit Banner"
    subtitle="Perbarui data banner dan status penayangannya."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.website.banners.update', $banner) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Judul</label>
            <input type="text" name="title" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('title', $banner->title) }}" placeholder="Masukkan judul banner">
            @error('title')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">URL Gambar</label>
            <input type="url" name="image_url" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('image_url', $banner->image_url) }}" placeholder="https://example.com/image.jpg">
            @error('image_url')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">URL Link (Opsional)</label>
            <input type="url" name="link" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('link', $banner->link) }}" placeholder="https://example.com">
            @error('link')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-950 mb-2">Tipe</label>
                <select name="type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="hero" {{ old('type', $banner->type) === 'hero' ? 'selected' : '' }}>Hero</option>
                    <option value="slider" {{ old('type', $banner->type) === 'slider' ? 'selected' : '' }}>Slider</option>
                </select>
                @error('type')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-950 mb-2">Urutan</label>
                <input type="number" name="order" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('order', $banner->order) }}" min="0">
                @error('order')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-950 mb-2">Status</label>
                <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="active" {{ old('status', $banner->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status', $banner->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <x-slot name="actionButtons">
            <button type="submit" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan Perubahan</button>
            <a href="{{ route('admin.website.banners.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
