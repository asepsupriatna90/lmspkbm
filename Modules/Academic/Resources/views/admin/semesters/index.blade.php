@extends('layouts.admin')

@section('content')
<x-page-header
    title="Semester"
    subtitle="Kelola semester dalam tahun ajaran"
    :primary-action="['label' => 'Buat Semester Baru', 'route' => 'admin.academic.semester.create']"
/>

@if($semesters->isEmpty())
    <x-empty-state
        title="Belum ada semester"
        description="Semester untuk tahun ajaran belum dibuat."
        :primary-action="['label' => 'Buat Semester Pertama', 'route' => 'admin.academic.semester.create']"
        next-step-hint="Setelah semester dibuat, Anda dapat mengelola paket dan kelas."
    />
@else
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Semester</h3>
                    <p class="text-sm text-gray-600">Total {{ $semesters->total() }} semester</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                    <form method="GET" class="flex flex-col sm:flex-row gap-2">
                        <select name="tahun_ajaran" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" onchange="this.form.submit()">
                            <option value="">Semua Tahun Ajaran</option>
                            @foreach($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" {{ $filters['tahun_ajaran'] == $ta->id ? 'selected' : '' }}>
                                {{ $ta->nama }}
                            </option>
                            @endforeach
                        </select>
                        <select name="status" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="draft" {{ $filters['status'] == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="active" {{ $filters['status'] == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="completed" {{ $filters['status'] == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="archived" {{ $filters['status'] == 'archived' ? 'selected' : '' }}>Arsip</option>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun Ajaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($semesters as $semester)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $semester->nama }}</div>
                            @if($semester->description)
                            <div class="text-sm text-gray-500">{{ Str::limit($semester->description, 50) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $semester->tahunAjaran->nama ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $semester->tanggal_mulai->format('d/m/Y') }} - {{ $semester->tanggal_selesai->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($semester->status == 'active')
                                <x-badge variant="green">Aktif</x-badge>
                            @elseif($semester->status == 'completed')
                                <x-badge variant="blue">Selesai</x-badge>
                            @elseif($semester->status == 'archived')
                                <x-badge variant="gray">Arsip</x-badge>
                            @else
                                <x-badge variant="yellow">Draft</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                @if(Route::has('admin.academic.semester.show'))
                                <a href="{{ route('admin.academic.semester.show', $semester) }}" class="text-indigo-600 hover:text-indigo-900">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @endif
                                @if(Route::has('admin.academic.semester.edit'))
                                <a href="{{ route('admin.academic.semester.edit', $semester) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if($semester->status != 'active' && Route::has('admin.academic.semester.activate'))
                                <form method="POST" action="{{ route('admin.academic.semester.activate', $semester) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-green-600 hover:text-green-900" onclick="return confirm('Aktifkan semester ini?')">
                                        <i class="fas fa-play"></i>
                                    </button>
                                </form>
                                @endif
                                @if($semester->status == 'active' && Route::has('admin.academic.semester.archive'))
                                <form method="POST" action="{{ route('admin.academic.semester.archive', $semester) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-orange-600 hover:text-orange-900" onclick="return confirm('Arsipkan semester ini?')">
                                        <i class="fas fa-archive"></i>
                                    </button>
                                </form>
                                @endif
                                @if(Route::has('admin.academic.semester.destroy'))
                                <form method="POST" action="{{ route('admin.academic.semester.destroy', $semester) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Hapus semester ini?')">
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

        @if($semesters->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $semesters->links() }}
        </div>
        @endif
    </div>
@endif
@endsection