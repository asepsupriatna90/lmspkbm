@extends('core::layouts.admin')

@section('content')
<x-page-header
    title="Tahun Ajaran"
    subtitle="Kelola tahun ajaran aktif sistem pembelajaran."
    :primary-action="['label' => 'Tambah Tahun Ajaran', 'route' => 'admin.academic.tahun-ajaran.create']"
/
>

@if($activeYear)
    <x-card class="mb-4">
        <div class="d-flex align-items-center gap-3">
            <i class="fas fa-info-circle fa-lg text-info"></i>
            <div>
                Tahun Ajaran Aktif Saat Ini: <strong>{{ $activeYear->nama }}</strong>
            </div>
        </div>
    </x-card>
@endif

<x-card class="mb-4">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-3">
        <div>
            <h6 class="mb-1">Daftar Tahun Ajaran</h6>
            <p class="small text-muted mb-0">Total {{ method_exists($tahunAjarans, 'total') ? $tahunAjarans->total() : $tahunAjarans->count() }} tahun ajaran</p>
        </div>
        <form method="GET" class="d-flex gap-2 align-items-center">
            <label class="visually-hidden" for="filter-status">Status</label>
            <select id="filter-status" name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="" {{ $filters['status'] === null ? 'selected' : '' }}>Semua Status</option>
                <option value="active" {{ $filters['status'] === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="archived" {{ $filters['status'] === 'archived' ? 'selected' : '' }}>Arsip</option>
                <option value="inactive" {{ $filters['status'] === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </form>
    </div>

    @if($tahunAjarans->isEmpty())
        <div class="py-5 text-center text-muted">
            <h5 class="mb-2">Belum ada tahun ajaran</h5>
            <p class="mb-4">Tahun ajaran belum dibuat. Buat tahun ajaran baru untuk mulai mengelola semester dan periode akademik.</p>
            <a href="{{ route('admin.academic.tahun-ajaran.create') }}" class="btn btn-primary">Buat Tahun Ajaran</a>
        </div>
    @else
        <div class="table-responsive">
            <x-data-table :headers="['#','Tahun Ajaran','Periode Akademik','Status','Semester','Aksi']">
                @foreach($tahunAjarans as $ta)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-semibold">{{ $ta->nama }}</div>
                            @if($ta->description)
                                <div class="small text-muted">{{ Str::limit($ta->description, 60) }}</div>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $ta->academic_period }}</td>
                        <td>
                            @if($ta->status === 'active')
                                <span class="badge bg-success">Aktif</span>
                            @elseif($ta->status === 'archived')
                                <span class="badge bg-warning text-dark">Arsip</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            @if($ta->semesters->isNotEmpty())
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($ta->semesters as $sem)
                                        <span class="badge bg-info text-dark">{{ $sem->nama }} ({{ ucfirst($sem->status) }})</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="small text-muted">Belum ada semester</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-2 justify-content-center">
                                <a href="{{ route('admin.academic.tahun-ajaran.show', $ta->id) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                                <a href="{{ route('admin.academic.tahun-ajaran.edit', $ta->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

                                @if($ta->status !== 'active')
                                    <form method="POST" action="{{ route('admin.academic.tahun-ajaran.activate', $ta->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Aktifkan tahun ajaran ini?')">Aktifkan</button>
                                    </form>
                                @endif

                                @if($ta->status === 'active')
                                    <form method="POST" action="{{ route('admin.academic.tahun-ajaran.archive', $ta->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-warning" onclick="return confirm('Arsipkan tahun ajaran ini?')">Arsipkan</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('admin.academic.tahun-ajaran.destroy', $ta->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus tahun ajaran ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>

        @if(method_exists($tahunAjarans, 'links'))
            <div class="mt-3">
                {{ $tahunAjarans->links() }}
            </div>
        @endif
    @endif
</x-card>

@include('academic::admin.tahun-ajaran.partials.modals')
@include('academic::admin.tahun-ajaran.partials.detail-modal')

<div id="tahun-ajaran-spma-state"
    data-open-modal="{{ $openModal ?? '' }}"
    data-edit-id="{{ $selectedAcademicYear->id ?? '' }}"
    data-show-detail="{{ isset($showAcademicYear) ? '1' : '0' }}"
    style="display:none;"
></div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var stateEl = document.getElementById('tahun-ajaran-spma-state');
        if (!stateEl) return;

        var openModal = stateEl.dataset.openModal || '';
        var editId = stateEl.dataset.editId || '';
        var showDetail = stateEl.dataset.showDetail === '1';

        if (openModal === 'create') {
            var modalEl = document.getElementById('modal-create-tahun');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (openModal === 'edit' && editId) {
            var modalEl = document.getElementById('modal-edit-tahun-' + editId);
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (showDetail) {
            var modalEl = document.getElementById('modal-show-tahun');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    });
</script>
@endpush
