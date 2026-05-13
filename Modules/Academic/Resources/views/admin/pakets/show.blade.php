@extends('layouts.admin')

@section('content')
<x-page-header
    title="Detail Paket"
    subtitle="{{ $paket->nama }}"
    :primary-action="['label' => 'Edit Paket', 'route' => 'admin.academic.paket.edit', 'params' => $paket]"
    :secondary-action="['label' => 'Kembali ke Daftar', 'route' => 'admin.academic.paket.index']"
/>

<div class="space-y-6">
    <!-- Paket Info -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Informasi Paket</h3>
        </div>

        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nama Paket</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $paket->nama }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Kode Paket</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <code class="bg-gray-100 px-2 py-1 rounded">{{ $paket->kode }}</code>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Jumlah Kelas</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $paket->kelas_count ?? 0 }} kelas</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Aksi</h3>
        </div>

        <div class="p-6">
            <div class="flex flex-wrap gap-3">
                @if(Route::has('admin.academic.paket.edit'))
                <a href="{{ route('admin.academic.paket.edit', $paket) }}"
                   class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Paket
                </a>
                @endif

                @if(Route::has('admin.academic.paket.destroy'))
                <form method="POST" action="{{ route('admin.academic.paket.destroy', $paket) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                            onclick="return confirm('Hapus paket ini? Data yang terkait mungkin akan terpengaruh.')">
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