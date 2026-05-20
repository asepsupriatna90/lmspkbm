@extends('core::layouts.admin')

@section('content')
<x-page-header
    title="Semester"
    subtitle="Kelola semester dalam tahun ajaran"
    :primary-action="['label' => 'Buat Semester Baru', 'route' => 'admin.academic.semester.create']"
/
>

@if($semesters->isEmpty())
    <x-empty-state
        title="Belum ada semester"
        description="Semester untuk tahun ajaran belum dibuat."
        :primary-action="['label' => 'Buat Semester Pertama', 'route' => 'admin.academic.semester.create']"
        next-step-hint="Setelah semester dibuat, Anda dapat mulai mengelola tahun ajaran dan kelas."
    />
@else
    <x-card class="mb-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-3">
            <div>
                <h6 class="mb-1">Daftar Semester</h6>
                <p class="small text-muted mb-0">Total {{ $semesters->total() }} semester</p>
            </div>
            <form method="GET" class="d-flex gap-2 align-items-center">
                <label class="visually-hidden" for="filter-tahun-ajaran">Tahun Ajaran</label>
                <select id="filter-tahun-ajaran" name="tahun_ajaran" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Tahun Ajaran</option>
                    @foreach($tahunAjarans as $ta)
                        <option value="{{ $ta->id }}" {{ $filters['tahun_ajaran'] == $ta->id ? 'selected' : '' }}>{{ $ta->nama }}</option>
                    @endforeach
                </select>

                <label class="visually-hidden" for="filter-status">Status</label>
                <select id="filter-status" name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ $filters['status'] == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="active" {{ $filters['status'] == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="completed" {{ $filters['status'] == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="archived" {{ $filters['status'] == 'archived' ? 'selected' : '' }}>Arsip</option>
                </select>
            </form>
        </div>

        <x-data-table :headers="['#', 'Semester', 'Tahun Ajaran', 'Periode', 'Status', 'Aksi']">
            @foreach($semesters as $semester)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-semibold">{{ $semester->nama }}</div>
                        @if($semester->description)
                            <div class="small text-muted">{{ Str::limit($semester->description, 60) }}</div>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $semester->tahunAjaran->nama ?? 'N/A' }}</td>
                    <td class="small text-muted">{{ $semester->tanggal_mulai->format('d/m/Y') }} - {{ $semester->tanggal_selesai->format('d/m/Y') }}</td>
                    <td>
                        @if($semester->status === 'active')
                            <span class="badge bg-success">Aktif</span>
                        @elseif($semester->status === 'completed')
                            <span class="badge bg-primary">Selesai</span>
                        @elseif($semester->status === 'archived')
                            <span class="badge bg-secondary">Arsip</span>
                        @else
                            <span class="badge bg-warning text-dark">Draft</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            @if(Route::has('admin.academic.semester.show'))
                                <a href="{{ route('admin.academic.semester.show', $semester) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                            @endif

                            @if(Route::has('admin.academic.semester.edit'))
                                <a href="{{ route('admin.academic.semester.edit', $semester) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif

                            @if($semester->status !== 'active' && Route::has('admin.academic.semester.activate'))
                                <form method="POST" action="{{ route('admin.academic.semester.activate', $semester) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Aktifkan semester ini?')">Aktifkan</button>
                                </form>
                            @endif

                            @if($semester->status === 'active' && Route::has('admin.academic.semester.archive'))
                                <form method="POST" action="{{ route('admin.academic.semester.archive', $semester) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-warning" onclick="return confirm('Arsipkan semester ini?')">Arsipkan</button>
                                </form>
                            @endif

                            @if(Route::has('admin.academic.semester.destroy'))
                                <form method="POST" action="{{ route('admin.academic.semester.destroy', $semester) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus semester ini?')">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-data-table>

        @if($semesters->hasPages())
            <div class="mt-3">
                {{ $semesters->links() }}
            </div>
        @endif
    </x-card>
@endif

@include('academic::admin.semesters.partials.modals')
@include('academic::admin.semesters.partials.detail-modal')

<div id="semester-spma-state"
    data-open-modal="{{ $openModal ?? '' }}"
    data-edit-id="{{ $selectedSemester->id ?? '' }}"
    data-show-detail="{{ isset($showSemester) ? '1' : '0' }}"
    style="display:none;"
></div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var stateEl = document.getElementById('semester-spma-state');
        if (!stateEl) return;

        var openModal = stateEl.dataset.openModal || '';
        var editId = stateEl.dataset.editId || '';
        var showDetail = stateEl.dataset.showDetail === '1';

        if (openModal === 'create') {
            var modalEl = document.getElementById('modal-create-semester');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (openModal === 'edit' && editId) {
            var modalEl = document.getElementById('modal-edit-semester-' + editId);
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (showDetail) {
            var modalEl = document.getElementById('modal-show-semester');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    });
</script>
@endpush
