@extends('core::layouts.admin')

@section('content')
<x-page-header
    title="Kelas"
    subtitle="Kelola kelas pembelajaran"
    :primary-action="['label' => 'Buat Kelas Baru', 'route' => 'admin.academic.kelas.create']"
/>

<x-card class="mb-4">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-3">
        <div>
            <h6 class="mb-1">Daftar Kelas</h6>
            <p class="small text-muted mb-0">Total {{ method_exists($kelas, 'total') ? $kelas->total() : $kelas->count() }} kelas</p>
        </div>

        <form method="GET" class="d-flex gap-2 align-items-center">
            <label class="visually-hidden" for="filter-paket">Paket</label>
            <select id="filter-paket" name="paket" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Paket</option>
                @foreach($pakets as $paket)
                    <option value="{{ $paket->id }}" {{ $filters['paket'] == $paket->id ? 'selected' : '' }}>{{ $paket->nama }}</option>
                @endforeach
            </select>

            <label class="visually-hidden" for="filter-semester">Semester</label>
            <select id="filter-semester" name="semester" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Semester</option>
                @foreach($semesters as $semester)
                    <option value="{{ $semester->id }}" {{ $filters['semester'] == $semester->id ? 'selected' : '' }}>{{ $semester->nama }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <x-data-table :headers="['#', 'Nama Kelas', 'Paket', 'Semester', 'Tutor', 'Aksi']">
        @if($kelas->isNotEmpty())
            @foreach($kelas as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-semibold">{{ $k->name }}</div>
                        @if($k->description)
                            <div class="small text-muted">{{ Str::limit($k->description, 60) }}</div>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $k->paket->nama ?? 'N/A' }}</td>
                    <td class="small text-muted">{{ $k->semester->nama ?? 'N/A' }}</td>
                    <td class="small text-muted">{{ optional($k->tutor->user)->name ?? 'Belum ditentukan' }}</td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            @if(Route::has('admin.academic.kelas.show'))
                                <a href="{{ route('admin.academic.kelas.show', $k) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                            @endif

                            @if(Route::has('admin.academic.kelas.edit'))
                                <a href="{{ route('admin.academic.kelas.edit', $k) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif

                            @if(Route::has('admin.academic.kelas.destroy'))
                                <form method="POST" action="{{ route('admin.academic.kelas.destroy', $k) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kelas ini?')">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="6" class="text-center py-4 text-muted">Belum ada kelas.</td>
            </tr>
        @endif
    </x-data-table>

    @if(method_exists($kelas, 'links') && $kelas->hasPages())
        <div class="mt-3">
            {{ $kelas->links() }}
        </div>
    @endif
</x-card>

@include('academic::admin.kelas.partials.modals')

<div id="kelas-spma-state" data-open-modal="{{ $openModal ?? '' }}" data-kelas-id="{{ $selectedKelas->id ?? '' }}" style="display:none;"></div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var stateEl = document.getElementById('kelas-spma-state');
        if (!stateEl) return;

        var openModal = stateEl.dataset.openModal || '';

        if (openModal === 'create') {
            var modalEl = document.getElementById('kelasCreateModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (openModal === 'edit') {
            var modalEl = document.getElementById('kelasEditModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (openModal === 'show') {
            var modalEl = document.getElementById('kelasShowModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    });
</script>
@endpush
