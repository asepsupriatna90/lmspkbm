@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Detail Tahun Ajaran: {{ $tahunAjaran->nama }}"
    subtitle="Informasi lengkap dan statistik tahun ajaran."
    contentClass="border-0 bg-transparent shadow-none"
>
    <x-slot name="headerActions">
        <a href="{{ route('admin.academic.tahun-ajaran.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
        </a>
        @if($tahunAjaran->status != 'active')
        <form action="{{ route('admin.academic.tahun-ajaran.activate', $tahunAjaran->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white confirm-activate">
                <i class="fas fa-check-circle mr-2"></i> Aktifkan
            </button>
        </form>
        @endif
    </x-slot>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Umum</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td width="140" class="text-muted">Nama</td>
                            <td class="fw-bold">: {{ $tahunAjaran->nama }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td>: 
                                @if($tahunAjaran->status == 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($tahunAjaran->status == 'archived')
                                    <span class="badge bg-warning text-dark">Arsip</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Mulai</td>
                            <td>: {{ $tahunAjaran->tanggal_mulai ? $tahunAjaran->tanggal_mulai->format('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Selesai</td>
                            <td>: {{ $tahunAjaran->tanggal_selesai ? $tahunAjaran->tanggal_selesai->format('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Dibuat Pada</td>
                            <td>: {{ $tahunAjaran->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                    @if($tahunAjaran->description)
                    <div class="mt-3">
                        <label class="text-muted small fw-bold text-uppercase">Keterangan:</label>
                        <p class="mb-0 small">{{ $tahunAjaran->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-md-6 mb-4">
            <div class="row h-100">
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Kelas</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistics['total_kelas'] ?? 0 }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-door-open fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Siswa</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistics['total_siswa'] ?? 0 }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-info">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Mata Pelajaran</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistics['total_mapel'] ?? 0 }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-book fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Ujian / Evaluasi</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistics['total_ujian'] ?? 0 }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Semester dalam Tahun Ajaran Ini</h6>
            <button class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Semester
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Semester</th>
                            <th>Tipe</th>
                            <th>Masa Berlaku</th>
                            <th>Status</th>
                            <th width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tahunAjaran->semesters as $sem)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $sem->nama }}</div>
                            </td>
                            <td>{{ ucfirst($sem->type) }}</td>
                            <td>
                                @if($sem->tanggal_mulai && $sem->tanggal_selesai)
                                <small>{{ $sem->tanggal_mulai->format('d M Y') }} - {{ $sem->tanggal_selesai->format('d M Y') }}</small>
                                @else
                                <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if($sem->status == 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light border">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada semester.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-page-structure>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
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
    });
</script>
@endpush
