@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Edit Kategori"
    subtitle="Perbarui informasi kategori artikel."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.website.categories.update', $category) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="text-sm font-semibold text-slate-700">Nama</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Deskripsi</label>
            <textarea name="description" rows="4" class="mt-1 w-full rounded-2xl border px-4 py-3">{{ old('description', $category->description) }}</textarea>
        </div>
        <x-slot name="actionButtons">
            <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Perbarui</button>
            <a href="{{ route('admin.website.categories.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
