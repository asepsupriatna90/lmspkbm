@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Tambah Pengumuman"
    subtitle="Buat pengumuman baru untuk website PKBM."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.website.announcements.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="text-sm font-semibold text-slate-700">Judul</label>
            <input type="text" name="title" value="{{ old('title') }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Konten</label>
            <textarea name="content" rows="10" class="mt-1 w-full rounded-2xl border px-4 py-3">{{ old('content') }}</textarea>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="text-sm font-semibold text-slate-700">Tipe</label>
                <select name="type" class="mt-1 w-full rounded-2xl border px-4 py-3">
                    <option value="info">Info</option>
                    <option value="event">Event</option>
                    <option value="urgent">Urgent</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Prioritas</label>
                <select name="priority" class="mt-1 w-full rounded-2xl border px-4 py-3">
                    <option value="low">Low</option>
                    <option value="normal">Normal</option>
                    <option value="high">High</option>
                </select>
            </div>
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Status</label>
            <select name="status" class="mt-1 w-full rounded-2xl border px-4 py-3">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Archived</option>
            </select>
        </div>
        <x-slot name="actionButtons">
            <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
            <a href="{{ route('admin.website.announcements.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
