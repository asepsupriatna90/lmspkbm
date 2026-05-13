@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Edit Artikel"
    subtitle="Perbarui konten artikel publik."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.website.articles.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="text-sm font-semibold text-slate-700">Judul</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Kategori</label>
            <select name="post_category_id" class="mt-1 w-full rounded-2xl border px-4 py-3">
                <option value="">-- Pilih --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($post->post_category_id == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Ringkasan</label>
            <textarea name="excerpt" rows="3" class="mt-1 w-full rounded-2xl border px-4 py-3">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Konten</label>
            <textarea name="content" rows="10" class="mt-1 w-full rounded-2xl border px-4 py-3">{{ old('content', $post->content) }}</textarea>
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Featured Image</label>
            <input type="file" name="featured_image" class="mt-1 w-full rounded-2xl border px-4 py-3" />
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Status</label>
            <select name="status" class="mt-1 w-full rounded-2xl border px-4 py-3">
                <option value="draft" @selected($post->status === 'draft')>Draft</option>
                <option value="published" @selected($post->status === 'published')>Published</option>
                <option value="archived" @selected($post->status === 'archived')>Archived</option>
            </select>
        </div>
        <x-slot name="actionButtons">
            <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Perbarui</button>
            <a href="{{ route('admin.website.articles.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
