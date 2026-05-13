@extends('layouts.admin')

@section('content')
<x-page-header
    title="Edit Kelas"
    subtitle="Perbarui informasi kelas"
    :primary-action="['label' => 'Kembali ke Daftar', 'route' => 'admin.academic.kelas.index']"
/>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Form Kelas</h3>
    </div>

    <form method="POST" action="{{ route('admin.academic.kelas.update', $kelas) }}" class="p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Kelas</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $kelas->nama) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                       placeholder="contoh: Kelas 10A, Kelas Komputer 1" required>
                @error('nama')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="paket_id" class="block text-sm font-medium text-gray-700">Paket</label>
                <select name="paket_id" id="paket_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                    <option value="">Pilih Paket</option>
                    @foreach($pakets as $paket)
                    <option value="{{ $paket->id }}" {{ old('paket_id', $kelas->paket_id) == $paket->id ? 'selected' : '' }}>
                        {{ $paket->nama }}
                    </option>
                    @endforeach
                </select>
                @error('paket_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="semester_id" class="block text-sm font-medium text-gray-700">Semester</label>
                <select name="semester_id" id="semester_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                    <option value="">Pilih Semester</option>
                    @foreach($semesters as $semester)
                    <option value="{{ $semester->id }}" {{ old('semester_id', $kelas->semester_id) == $semester->id ? 'selected' : '' }}>
                        {{ $semester->nama }}
                    </option>
                    @endforeach
                </select>
                @error('semester_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tutor_id" class="block text-sm font-medium text-gray-700">Tutor</label>
                <select name="tutor_id" id="tutor_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Pilih Tutor (Opsional)</option>
                    <!-- TODO: Load tutors from database -->
                    <option value="1" {{ old('tutor_id', $kelas->tutor_id) == '1' ? 'selected' : '' }}>Tutor 1</option>
                    <option value="2" {{ old('tutor_id', $kelas->tutor_id) == '2' ? 'selected' : '' }}>Tutor 2</option>
                </select>
                @error('tutor_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.academic.kelas.index') }}"
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <i class="fas fa-save mr-2"></i>
                Perbarui Kelas
            </button>
        </div>
    </form>
</div>
@endsection