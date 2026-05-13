@extends('layouts.admin')

@section('content')
<x-page-header
    title="Paket"
    subtitle="Kelola paket pembelajaran"
    :primary-action="['label' => 'Buat Paket Baru', 'route' => 'admin.academic.paket.create']"
/>

@if($pakets->isEmpty())
    <x-empty-state
        title="Belum ada paket"
        description="Paket pembelajaran belum dibuat."
        :primary-action="['label' => 'Buat Paket Pertama', 'route' => 'admin.academic.paket.create']"
        next-step-hint="Setelah paket dibuat, Anda dapat membuat kelas berdasarkan paket ini."
    />
@else
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Paket</h3>
                    <p class="text-sm text-gray-600">Total {{ $pakets->total() }} paket</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Paket</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pakets as $paket)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $paket->nama }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <code class="bg-gray-100 px-2 py-1 rounded text-xs">{{ $paket->kode }}</code>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $paket->kelas_count ?? 0 }} kelas
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                @if(Route::has('admin.academic.paket.show'))
                                <a href="{{ route('admin.academic.paket.show', $paket) }}" class="text-indigo-600 hover:text-indigo-900">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @endif
                                @if(Route::has('admin.academic.paket.edit'))
                                <a href="{{ route('admin.academic.paket.edit', $paket) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if(Route::has('admin.academic.paket.destroy'))
                                <form method="POST" action="{{ route('admin.academic.paket.destroy', $paket) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Hapus paket ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($pakets->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $pakets->links() }}
        </div>
        @endif
    </div>
@endif
@endsection