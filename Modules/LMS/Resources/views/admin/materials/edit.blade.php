@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Edit Materi"
    subtitle="Perbarui materi pembelajaran yang sudah tersedia."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.pembelajaran.materials.update', $material->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block">Modul</label>
            <select name="module_id" class="form-input w-full">
                @foreach($modules as $mod)
                    <option value="{{ $mod->id }}" {{ $material->module_id == $mod->id ? 'selected' : '' }}>{{ $mod->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block">Judul</label>
            <input type="text" name="title" value="{{ old('title', $material->title) }}" class="form-input w-full" />
        </div>
        <div class="mb-4">
            <label class="block">Isi Materi</label>
            <textarea name="content" class="form-input w-full">{{ old('content', $material->content) }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block">Ringkasan</label>
            <textarea name="summary" class="form-input w-full">{{ old('summary', $material->summary) }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block">Tipe</label>
            <select name="type" class="form-input w-full">
                <option value="text" @selected(old('type', $material->type) === 'text')>Text</option>
                <option value="document" @selected(old('type', $material->type) === 'document')>Document</option>
                <option value="link" @selected(old('type', $material->type) === 'link')>Link</option>
                <option value="embed" @selected(old('type', $material->type) === 'embed')>Embed</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block">File Baru</label>
            <input type="file" name="file" class="form-input w-full" />
            @if($material->file_name)
                <p class="text-sm text-gray-500 mt-1">File aktif: {{ $material->file_name }}</p>
            @endif
        </div>
        <div class="mb-4">
            <label class="block">Urutan</label>
            <input type="number" name="order" value="{{ old('order', $material->order) }}" class="form-input w-full" />
        </div>
        <div class="mb-4">
            <label class="block">Estimasi Baca (menit)</label>
            <input type="number" name="estimated_read_time" value="{{ old('estimated_read_time', $material->estimated_read_time) }}" class="form-input w-full" />
        </div>
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_downloadable" value="1" class="form-checkbox" @checked(old('is_downloadable', $material->is_downloadable))>
                <span class="ml-2">Bisa diunduh</span>
            </label>
        </div>
        <x-slot name="actionButtons">
            <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
            <a href="{{ route('admin.pembelajaran.materials.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
