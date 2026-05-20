@extends('layouts.app')

@section('title','Create Post - CMS')

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-semibold">Buat Artikel Baru</h2>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route(\\Illuminate\\Support\\Facades\\Route::has('admin.cms.posts.store') ? 'admin.cms.posts.store' : 'admin.cms.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Judul</label>
                <input type="text" name="title" value="{{ old('title') }}" class="mt-1 block w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Slug (opsional)</label>
                <input type="text" name="slug" value="{{ old('slug') }}" class="mt-1 block w-full border rounded px-3 py-2">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Excerpt</label>
                <textarea name="excerpt" class="mt-1 block w-full border rounded px-3 py-2" rows="3">{{ old('excerpt') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Konten</label>
                <textarea name="content" class="mt-1 block w-full border rounded px-3 py-2" rows="10">{{ old('content') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Featured Image</label>
                <input type="file" name="featured_image" class="mt-1">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="post_category_id" class="mt-1 block w-full border rounded px-3 py-2">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="mt-1 block w-full border rounded px-3 py-2">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Published At (opsional)</label>
                <input type="datetime-local" name="published_at" class="mt-1 block w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mt-4">
            <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
            <a href="{{ route(\\Illuminate\\Support\\Facades\\Route::has('admin.cms.posts.index') ? 'admin.cms.posts.index' : 'admin.cms.posts.index') }}" class="ml-2 text-gray-600">Batal</a>
        </div>
    </form>
</div>
@endsection
