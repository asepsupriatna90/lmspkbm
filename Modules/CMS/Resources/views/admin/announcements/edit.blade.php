@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Edit Pengumuman"
    subtitle="Perbarui konten pengumuman publik."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.website.announcements.update', $announcement) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="text-sm font-semibold text-slate-700">Judul</label>
            <input type="text" name="title" value="{{ old('title', $announcement->title) }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Konten</label>
            <textarea name="content" rows="10" class="mt-1 w-full rounded-2xl border px-4 py-3">{{ old('content', $announcement->content) }}</textarea>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="text-sm font-semibold text-slate-700">Tipe</label>
                <select name="type" class="mt-1 w-full rounded-2xl border px-4 py-3">
                    <option value="info" @selected($announcement->type === 'info')>Info</option>
                    <option value="event" @selected($announcement->type === 'event')>Event</option>
                    <option value="urgent" @selected($announcement->type === 'urgent')>Urgent</option>
                    <option value="maintenance" @selected($announcement->type === 'maintenance')>Maintenance</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Prioritas</label>
                <select name="priority" class="mt-1 w-full rounded-2xl border px-4 py-3">
                    <option value="low" @selected($announcement->priority === 'low')>Low</option>
                    <option value="normal" @selected($announcement->priority === 'normal')>Normal</option>
                    <option value="high" @selected($announcement->priority === 'high')>High</option>
                </select>
            </div>
        </div>
        <div>
            <label class="text-sm font-semibold text-slate-700">Status</label>
            <select name="status" class="mt-1 w-full rounded-2xl border px-4 py-3">
                <option value="draft" @selected($announcement->status === 'draft')>Draft</option>
                <option value="published" @selected($announcement->status === 'published')>Published</option>
                <option value="archived" @selected($announcement->status === 'archived')>Archived</option>
            </select>
        </div>
        <x-slot name="actionButtons">
            <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Perbarui</button>
            <a href="{{ route('admin.website.announcements.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
