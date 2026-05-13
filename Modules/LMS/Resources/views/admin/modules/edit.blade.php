@extends('layouts.admin')

@section('title', $title ?? 'Edit Modul')

@section('content')
    <x-page-structure
        title="Edit Modul"
        subtitle="Perbarui data modul pembelajaran."
        contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
    >
        <form action="{{ route('admin.pembelajaran.modules.update', $module->id) }}" method="post" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Judul Modul</label>
                <input type="text" name="title" class="mt-1 block w-full border rounded px-3 py-2" value="{{ old('title', $module->title) }}">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Kelas</label>
                <select name="classroom_id" class="mt-1 block w-full border rounded px-3 py-2">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" @if(old('classroom_id', $module->classroom_id) == $k->id) selected @endif>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                <select name="subject_id" class="mt-1 block w-full border rounded px-3 py-2">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" @if(old('subject_id', $module->subject_id) == $subject->id) selected @endif>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="description" class="mt-1 block w-full border rounded px-3 py-2" rows="4">{{ old('description', $module->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Urutan</label>
                <input type="number" name="order" class="mt-1 block w-32 border rounded px-3 py-2" value="{{ old('order', $module->order) }}">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="mt-1 block w-full border rounded px-3 py-2">
                    <option value="draft" @selected(old('status', $module->status) === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $module->status) === 'published')>Published</option>
                    <option value="archived" @selected(old('status', $module->status) === 'archived')>Archived</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_mandatory" class="form-checkbox" @checked(old('is_mandatory', $module->is_mandatory))>
                    <span class="ml-2">Wajib dipelajari</span>
                </label>
            </div>

            <x-slot name="actionButtons">
                <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Perbarui</button>
                <a href="{{ route('admin.pembelajaran.modules.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
            </x-slot>
        </form>
    </x-page-structure>
@endsection
