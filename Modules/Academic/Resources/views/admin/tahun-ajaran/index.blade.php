@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Tahun Ajaran"
    subtitle="Kelola tahun ajaran aktif sistem pembelajaran."
    contentClass="border-0 bg-transparent shadow-none"
>
    <x-slot name="headerActions">
        <button type="button" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white" data-bs-toggle="modal" data-bs-target="#modalCreate">
            <i class="fas fa-plus mr-2"></i> Tambah Tahun Ajaran
        </button>
    </x-slot>

    @if($activeYear)
    <div class="alert alert-info border-start border-4 border-info d-flex align-items-center mb-4" role="alert">
        <i class="fas fa-info-circle fa-lg me-3"></i>
        <div>
            Tahun Ajaran Aktif Saat Ini: <strong>{{ $activeYear->nama }}</strong>
        </div>
    </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Tahun Ajaran</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Tahun Ajaran</th>
                            <th>Masa Berlaku</th>
                            <th>Status</th>
                            <th>Semester</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tahunAjarans as $ta)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold">{{ $ta->nama }}</div>
                                @if($ta->description)
                                <small class="text-muted">{{ Str::limit($ta->description, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                @if($ta->tanggal_mulai && $ta->tanggal_selesai)
                                <small>{{ $ta->tanggal_mulai->format('d M Y') }} - {{ $ta->tanggal_selesai->format('d M Y') }}</small>
                                @else
                                <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if($ta->status == 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($ta->status == 'archived')
                                    <span class="badge bg-warning text-dark">Arsip</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    @foreach($ta->semesters as $sem)
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">
                                            {{ $sem->nama }} ({{ $sem->status }})
                                        </span>
                                    @endforeach
                                    @if($ta->semesters->isEmpty())
                                        <span class="text-muted small">Belum ada semester</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Opsi
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.academic.tahun-ajaran.show', $ta->id) }}">
                                                <i class="fas fa-eye fa-sm me-2 text-primary"></i> Lihat Detail
                                            </a>
                                        </li>
                                        <li>
                                            <button class="dropdown-item btn-edit" 
                                                data-id="{{ $ta->id }}" 
                                                data-nama="{{ $ta->nama }}"
                                                data-mulai="{{ $ta->tanggal_mulai ? $ta->tanggal_mulai->format('Y-m-d') : '' }}"
                                                data-selesai="{{ $ta->tanggal_selesai ? $ta->tanggal_selesai->format('Y-m-d') : '' }}"
                                                data-desc="{{ $ta->description }}"
                                                data-status="{{ $ta->status }}">
                                                <i class="fas fa-edit fa-sm me-2 text-info"></i> Edit
                                            </button>
                                        </li>
                                        @if($ta->status != 'active')
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.academic.tahun-ajaran.activate', $ta->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="dropdown-item text-success confirm-activate">
                                                    <i class="fas fa-check-circle fa-sm me-2"></i> Aktifkan
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        @if($ta->status != 'archived')
                                        <li>
                                            <form action="{{ route('admin.academic.tahun-ajaran.archive', $ta->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="dropdown-item text-warning confirm-archive">
                                                    <i class="fas fa-archive fa-sm me-2"></i> Arsipkan
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        @if($ta->status != 'active')
                                        <li>
                                            <form action="{{ route('admin.academic.tahun-ajaran.destroy', $ta->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger confirm-delete">
                                                    <i class="fas fa-trash fa-sm me-2"></i> Hapus
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-times fa-3x mb-3 opacity-25"></i>
                                <p>Belum ada data tahun ajaran.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if(method_exists($tahunAjarans, 'links'))
            <div class="mt-4">
                {{ $tahunAjarans->links() }}
            </div>
            @endif
        </div>
    </div>

    <x-slot name="modals">

<!-- Modal Create -->
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.academic.tahun-ajaran.store') }}" method="POST">
            @csrf
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title">Tambah Tahun Ajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Tahun Ajaran <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: 2025/2026" required>
                        <div class="form-text">Format: YYYY/YYYY</div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Opsional..."></textarea>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="auto_create_semesters" value="1" id="autoCreate" checked>
                        <label class="form-check-label" for="autoCreate">Otomatis buat Semester Ganjil & Genap</label>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title">Edit Tahun Ajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Tahun Ajaran <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="edit_mulai" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="edit_selesai" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="description" id="edit_desc" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

    </x-slot>
</x-page-structure>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.btn-edit').click(function() {
            const data = $(this).data();
            $('#edit_nama').val(data.nama);
            $('#edit_mulai').val(data.mulai);
            $('#edit_selesai').val(data.selesai);
            $('#edit_desc').val(data.desc);
            
            const action = `{{ route('admin.academic.tahun-ajaran.update', ':id') }}`.replace(':id', data.id);
            $('#formEdit').attr('action', action);
            
            $('#modalEdit').modal('show');
        });

        $('.confirm-activate').click(function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Aktifkan Tahun Ajaran?',
                text: "Tahun ajaran lain yang aktif akan otomatis dinonaktifkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Aktifkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $(this).closest('form').submit();
                }
            });
        });

        $('.confirm-archive').click(function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Arsipkan Tahun Ajaran?',
                text: "Data tahun ajaran ini akan tetap tersimpan namun tidak bisa diubah.",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Arsipkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $(this).closest('form').submit();
                }
            });
        });

        $('.confirm-delete').click(function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus Tahun Ajaran?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'danger',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $(this).closest('form').submit();
                }
            });
        });
    });
</script>
@endpush
