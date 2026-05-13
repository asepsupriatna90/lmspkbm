@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Tambah Tahun Ajaran"
    subtitle="Lengkapi data periode ajaran untuk struktur akademik."
    contentClass="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
>
    <form action="{{ route('admin.academic.tahun-ajaran.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama (YYYY/YYYY)</label>
            <input type="text" name="nama" class="mt-1 block w-full rounded-lg border-gray-300" required>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="mt-1 block w-full rounded-lg border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="mt-1 block w-full rounded-lg border-gray-300">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Keterangan</label>
            <textarea name="description" rows="4" class="mt-1 block w-full rounded-lg border-gray-300"></textarea>
        </div>

        <x-slot name="actionButtons">
            <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
            <a href="{{ route('admin.academic.tahun-ajaran.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
        </x-slot>
    </form>
</x-page-structure>
@endsection
