@extends('layouts.admin')

@section('title','Edit Category - CMS')

@section('content')
<div class="mb-6">
    <h2 class="text-lg font-semibold">Ubah Kategori</h2>
</div>

<div class="bg-white shadow rounded p-4">
    <form action="{{ route('admin.cms.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="border rounded px-3 py-2">
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="border rounded px-3 py-2">
        </div>
        <div class="mt-3">
            <textarea name="description" class="w-full border rounded px-3 py-2" rows="4">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="mt-3">
            <button class="px-3 py-2 bg-blue-600 text-white rounded">Simpan</button>
            <a href="{{ route('admin.cms.categories.index') }}" class="ml-2 text-gray-600">Batal</a>
        </div>
    </form>
</div>
@endsection
