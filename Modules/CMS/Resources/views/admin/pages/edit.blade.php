@extends('cms::admin.layouts.dashboard')

@section('content')
<x-page-structure
    title="Edit Halaman"
    subtitle="Perbarui konten halaman statis website."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.website.pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Judul</label>
            <input type="text" name="title" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('title', $page->title) }}" placeholder="Masukkan judul halaman">
            @error('title')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Slug</label>
            <input type="text" name="slug" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('slug', $page->slug) }}" placeholder="halaman-slug">
            @error('slug')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Konten</label>
            <textarea name="content" required rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Masukkan konten halaman">{{ old('content', $page->content) }}</textarea>
            @error('content')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Gambar Unggulan</label>
            @if($page->featured_image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $page->featured_image) }}" alt="{{ $page->title }}" class="h-32 w-auto rounded">
                </div>
            @endif
            <input type="file" name="featured_image" accept="image/*" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('featured_image')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-950 mb-2">Meta Judul</label>
                <input type="text" name="meta_title" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('meta_title', $page->meta_title) }}" placeholder="SEO meta title">
                @error('meta_title')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-950 mb-2">Status</label>
                <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="draft" {{ old('status', $page->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $page->status) === 'published' ? 'selected' : '' }}>Dipublikasi</option>
                </select>
                @error('status')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Meta Deskripsi</label>
            <textarea name="meta_description" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="SEO meta description">{{ old('meta_description', $page->meta_description) }}</textarea>
            @error('meta_description')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <x-slot name="actionButtons">
            <button type="submit" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan Perubahan</button>
            <a href="{{ route('admin.website.pages.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
