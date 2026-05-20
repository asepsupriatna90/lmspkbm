@extends('layouts.app')

@section('title','Edit Post - CMS')

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-semibold">Ubah Artikel</h2>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route(\\Illuminate\\Support\\Facades\\Route::has('admin.cms.posts.update') ? 'admin.cms.posts.update' : 'admin.cms.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Judul</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" class="mt-1 block w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Slug (opsional)</label>
                <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="mt-1 block w-full border rounded px-3 py-2">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Excerpt</label>
                <textarea name="excerpt" class="mt-1 block w-full border rounded px-3 py-2" rows="3">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Konten</label>
                <textarea name="content" class="mt-1 block w-full border rounded px-3 py-2" rows="10">{{ old('content', $post->content) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Featured Image</label>
                <input type="file" name="featured_image" class="mt-1">
                @if($post->featured_image)
                    <div class="mt-2"><img src="{{ asset('storage/'.$post->featured_image) }}" alt="cover" class="w-40"></div>
                @endif
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="post_category_id" class="mt-1 block w-full border rounded px-3 py-2">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (old('post_category_id', $post->post_category_id) == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="mt-1 block w-full border rounded px-3 py-2">
                    <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Published At (opsional)</label>
                <input type="datetime-local" name="published_at" value="{{ optional($post->published_at)->format('Y-m-d\TH:i') }}" class="mt-1 block w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mt-4">
            <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan Perubahan</button>
            <a href="{{ route(\\Illuminate\\Support\\Facades\\Route::has('admin.cms.posts.index') ? 'admin.cms.posts.index' : 'admin.cms.posts.index') }}" class="ml-2 text-gray-600">Batal</a>
        </div>
    </form>
</div>
@endsection
