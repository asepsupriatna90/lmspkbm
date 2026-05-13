@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Edit Tugas"
    subtitle="Perbarui detail tugas dan parameter penilaian."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.pembelajaran.assignments.update', $assignment->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block">Modul</label>
            <select name="module_id" class="form-input w-full">
                @foreach($modules as $mod)
                    <option value="{{ $mod->id }}" {{ $assignment->module_id == $mod->id ? 'selected' : '' }}>{{ $mod->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block">Judul</label>
            <input type="text" name="title" value="{{ old('title', $assignment->title) }}" class="form-input w-full" />
        </div>
        <div class="mb-4">
            <label class="block">Deskripsi</label>
            <textarea name="description" class="form-input w-full">{{ old('description', $assignment->description) }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block">Instruksi</label>
            <textarea name="instructions" class="form-input w-full">{{ old('instructions', $assignment->instructions) }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block">Tipe</label>
            <select name="type" class="form-input w-full">
                <option value="text" @selected(old('type', $assignment->type) === 'text')>Text</option>
                <option value="file" @selected(old('type', $assignment->type) === 'file')>File</option>
                <option value="link" @selected(old('type', $assignment->type) === 'link')>Link</option>
                <option value="mixed" @selected(old('type', $assignment->type) === 'mixed')>Mixed</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block">Status</label>
            <select name="status" class="form-input w-full">
                <option value="draft" @selected(old('status', $assignment->status) === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $assignment->status) === 'published')>Published</option>
                <option value="closed" @selected(old('status', $assignment->status) === 'closed')>Closed</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block">Batas Waktu</label>
            <input type="datetime-local" name="due_date" value="{{ old('due_date', optional($assignment->due_date)->format('Y-m-d\TH:i')) }}" class="form-input w-full" />
        </div>
        <div class="mb-4">
            <label class="block">Nilai Maksimum</label>
            <input type="number" name="max_score" value="{{ old('max_score', $assignment->max_score) }}" class="form-input w-full" />
        </div>
        <div class="mb-4">
            <label class="block">Urutan</label>
            <input type="number" name="order" value="{{ old('order', $assignment->order ?? 1) }}" class="form-input w-full" />
        </div>
        <div class="mb-4">
            <label class="block">Batas Denda (%)</label>
            <input type="number" step="0.01" name="late_penalty_percentage" value="{{ old('late_penalty_percentage', $assignment->late_penalty_percentage) }}" class="form-input w-full" />
        </div>
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_mandatory" value="1" class="form-checkbox" @checked(old('is_mandatory', $assignment->is_mandatory))>
                <span class="ml-2">Wajib dikerjakan</span>
            </label>
        </div>
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="allow_late_submission" value="1" class="form-checkbox" @checked(old('allow_late_submission', $assignment->allow_late_submission))>
                <span class="ml-2">Izinkan terlambat</span>
            </label>
        </div>
        <x-slot name="actionButtons">
            <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
            <a href="{{ route('admin.pembelajaran.assignments.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
