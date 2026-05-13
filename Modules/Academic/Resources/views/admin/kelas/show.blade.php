@extends('layouts.admin')

@section('content')
<x-page-header
    title="Detail Kelas"
    :subtitle="$kelas->nama"
    :secondary-action="['label' => 'Kembali ke Daftar', 'route' => 'admin.academic.kelas.index']"
/>

<div class="space-y-6">
    <div class="flex justify-end">
        @if(Route::has('admin.academic.kelas.edit'))
        <a href="{{ route('admin.academic.kelas.edit', $kelas) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
            Edit Kelas
        </a>
        @endif
    </div>

    <!-- Basic Information -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Informasi Kelas</h3>
        </div>

        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nama Kelas</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $kelas->nama }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Paket</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $kelas->paket->nama ?? 'N/A' }}
                        @if($kelas->paket && $kelas->paket->kode)
                        <span class="text-gray-500">({{ $kelas->paket->kode }})</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Semester</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $kelas->semester->nama ?? 'N/A' }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Tutor</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $kelas->tutor->name ?? 'Belum ditentukan' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Dibuat</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $kelas->created_at->format('d M Y, H:i') }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Terakhir Diperbarui</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $kelas->updated_at->format('d M Y, H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Subjects Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Mata Pelajaran</h3>
                <!-- TODO: Add subject management in Phase 2 -->
                <span class="text-sm text-gray-500">Fitur akan ditambahkan</span>
            </div>
        </div>

        <div class="p-6">
            @if($kelas->subjects && $kelas->subjects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($kelas->subjects as $subject)
                <div class="border border-gray-200 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900">{{ $subject->nama }}</h4>
                    <p class="text-sm text-gray-600">{{ $subject->kode }}</p>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <i class="fas fa-book text-gray-400 text-3xl mb-4"></i>
                <p class="text-gray-500">Belum ada mata pelajaran yang ditambahkan</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Students Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Siswa</h3>
                <!-- TODO: Add student management in Phase 3 -->
                <span class="text-sm text-gray-500">Fitur akan ditambahkan</span>
            </div>
        </div>

        <div class="p-6">
            <div class="text-center py-8">
                <i class="fas fa-users text-gray-400 text-3xl mb-4"></i>
                <p class="text-gray-500">Belum ada siswa yang terdaftar</p>
            </div>
        </div>
    </div>
</div>
@endsection