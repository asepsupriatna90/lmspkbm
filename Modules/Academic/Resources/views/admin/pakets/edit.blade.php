@extends('layouts.admin')

@section('content')
<x-page-header
    title="{{ isset($paket) ? 'Edit Paket' : 'Buat Paket Baru' }}"
    subtitle="{{ isset($paket) ? 'Perbarui informasi paket' : 'Tambahkan paket pembelajaran baru' }}"
    :primary-action="['label' => 'Kembali ke Daftar', 'route' => 'admin.academic.paket.index']"
/>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Form Paket</h3>
    </div>

    <form method="POST" action="{{ isset($paket) ? route('admin.academic.paket.update', $paket) : route('admin.academic.paket.store') }}" class="p-6 space-y-6">
        @csrf
        @if(isset($paket))
        @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Paket</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $paket->nama ?? '') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                       placeholder="contoh: Paket A, Paket Komputer" required>
                @error('nama')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kode" class="block text-sm font-medium text-gray-700">Kode Paket</label>
                <input type="text" name="kode" id="kode" value="{{ old('kode', $paket->kode ?? '') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                       placeholder="contoh: PAKET_A, PKT-KMP" required>
                <p class="mt-1 text-sm text-gray-500">Gunakan huruf besar, angka, dash (-), dan underscore (_)</p>
                @error('kode')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.academic.paket.index') }}"
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <i class="fas fa-save mr-2"></i>
                {{ isset($paket) ? 'Perbarui' : 'Simpan' }} Paket
            </button>
        </div>
    </form>
</div>
@endsection