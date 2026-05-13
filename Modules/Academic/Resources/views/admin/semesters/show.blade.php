@extends('layouts.admin')

@section('content')
<x-page-header
    title="Detail Semester"
    subtitle="{{ $semester->nama }}"
    :primary-action="['label' => 'Edit Semester', 'route' => 'admin.academic.semester.edit', 'params' => $semester]"
    :secondary-action="['label' => 'Kembali ke Daftar', 'route' => 'admin.academic.semester.index']"
/>

<div class="space-y-6">
    <!-- Semester Info -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Informasi Semester</h3>
        </div>

        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nama Semester</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $semester->nama }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Tahun Ajaran</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $semester->tahunAjaran->nama ?? 'N/A' }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Mulai</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $semester->tanggal_mulai->format('d F Y') }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Selesai</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $semester->tanggal_selesai->format('d F Y') }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        @if($semester->status == 'active')
                            <x-badge variant="green">Aktif</x-badge>
                        @elseif($semester->status == 'completed')
                            <x-badge variant="blue">Selesai</x-badge>
                        @elseif($semester->status == 'archived')
                            <x-badge variant="gray">Arsip</x-badge>
                        @else
                            <x-badge variant="yellow">Draft</x-badge>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Urutan</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $semester->order }}</dd>
                </div>
            </dl>

            @if($semester->description)
            <div class="mt-6">
                <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $semester->description }}</dd>
            </div>
            @endif
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Aksi</h3>
        </div>

        <div class="p-6">
            <div class="flex flex-wrap gap-3">
                @if(Route::has('admin.academic.semester.edit'))
                <a href="{{ route('admin.academic.semester.edit', $semester) }}"
                   class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Semester
                </a>
                @endif

                @if($semester->status != 'active' && Route::has('admin.academic.semester.activate'))
                <form method="POST" action="{{ route('admin.academic.semester.activate', $semester) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                            onclick="return confirm('Aktifkan semester ini?')">
                        <i class="fas fa-play mr-2"></i>
                        Aktifkan
                    </button>
                </form>
                @endif

                @if($semester->status == 'active' && Route::has('admin.academic.semester.archive'))
                <form method="POST" action="{{ route('admin.academic.semester.archive', $semester) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500"
                            onclick="return confirm('Arsipkan semester ini?')">
                        <i class="fas fa-archive mr-2"></i>
                        Arsipkan
                    </button>
                </form>
                @endif

                @if(Route::has('admin.academic.semester.destroy'))
                <form method="POST" action="{{ route('admin.academic.semester.destroy', $semester) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                            onclick="return confirm('Hapus semester ini? Data yang terkait mungkin akan terpengaruh.')">
                        <i class="fas fa-trash mr-2"></i>
                        Hapus
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection