@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Edit Tahun Ajaran"
    subtitle="Perbarui data periode ajaran yang sudah terdaftar."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.academic.tahun-ajaran.update', $tahunAjaran->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama (YYYY/YYYY)</label>
            <input type="text" name="nama" class="mt-1 block w-full rounded-lg border-gray-300" value="{{ old('nama', $tahunAjaran->nama) }}" required>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="mt-1 block w-full rounded-lg border-gray-300" value="{{ optional($tahunAjaran->tanggal_mulai)->format('Y-m-d') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="mt-1 block w-full rounded-lg border-gray-300" value="{{ optional($tahunAjaran->tanggal_selesai)->format('Y-m-d') }}">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Keterangan</label>
            <textarea name="description" rows="4" class="mt-1 block w-full rounded-lg border-gray-300">{{ old('description', $tahunAjaran->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 block w-full rounded-lg border-gray-300">
                <option value="draft" {{ $tahunAjaran->status=='draft' ? 'selected' : '' }}>Draft</option>
                <option value="active" {{ $tahunAjaran->status=='active' ? 'selected' : '' }}>Active</option>
                <option value="archived" {{ $tahunAjaran->status=='archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>

        <x-slot name="actionButtons">
            <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Update</button>
            <a href="{{ route('admin.academic.tahun-ajaran.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
