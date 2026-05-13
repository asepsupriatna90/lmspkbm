@extends('layouts.admin')

@section('content')
<x-page-header
    title="Kelas"
    subtitle="Kelola kelas pembelajaran"
    :primary-action="['label' => 'Buat Kelas Baru', 'route' => 'admin.academic.kelas.create']"
/>

@if($kelas->isEmpty())
    <x-empty-state
        title="Belum ada kelas"
        description="Kelas untuk semester ini belum dibuat."
        :primary-action="['label' => 'Buat Kelas Pertama', 'route' => 'admin.academic.kelas.create']"
        next-step-hint="Setelah kelas dibuat, Anda dapat menambahkan siswa dan mata pelajaran."
    />
@else
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Kelas</h3>
                    <p class="text-sm text-gray-600">Total {{ $kelas->total() }} kelas</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                    <form method="GET" class="flex flex-col sm:flex-row gap-2">
                        <select name="paket" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" onchange="this.form.submit()">
                            <option value="">Semua Paket</option>
                            @foreach($pakets as $paket)
                            <option value="{{ $paket->id }}" {{ $filters['paket'] == $paket->id ? 'selected' : '' }}>
                                {{ $paket->nama }}
                            </option>
                            @endforeach
                        </select>
                        <select name="semester" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" onchange="this.form.submit()">
                            <option value="">Semua Semester</option>
                            @foreach($semesters as $semester)
                            <option value="{{ $semester->id }}" {{ $filters['semester'] == $semester->id ? 'selected' : '' }}>
                                {{ $semester->nama }}
                            </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paket</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tutor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($kelas as $k)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $k->nama }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $k->paket->nama ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $k->semester->nama ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $k->tutor->name ?? 'Belum ditentukan' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                @if(Route::has('admin.academic.kelas.show'))
                                <a href="{{ route('admin.academic.kelas.show', $k) }}" class="text-indigo-600 hover:text-indigo-900">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @endif
                                @if(Route::has('admin.academic.kelas.edit'))
                                <a href="{{ route('admin.academic.kelas.edit', $k) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if(Route::has('admin.academic.kelas.destroy'))
                                <form method="POST" action="{{ route('admin.academic.kelas.destroy', $k) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Hapus kelas ini?')">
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

        @if($kelas->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $kelas->links() }}
        </div>
        @endif
    </div>
@endif
@endsection