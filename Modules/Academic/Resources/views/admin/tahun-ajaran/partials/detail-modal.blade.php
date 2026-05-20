@if(!empty($showAcademicYear))
    <div class="modal fade" id="modal-show-tahun" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Tahun Ajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <h6 class="mb-2">Informasi Umum</h6>
                                <dl class="row">
                                    <dt class="col-5 text-muted">Nama</dt>
                                    <dd class="col-7">{{ $showAcademicYear->nama }}</dd>

                                    <dt class="col-5 text-muted">Status</dt>
                                    <dd class="col-7">
                                        @if($showAcademicYear->status === 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($showAcademicYear->status === 'archived')
                                            <span class="badge bg-warning text-dark">Arsip</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                    </dd>

                                    <dt class="col-5 text-muted">Periode Akademik</dt>
                                    <dd class="col-7">{{ $showAcademicYear->academic_period }}</dd>

                                    <dt class="col-5 text-muted">Tanggal Mulai</dt>
                                    <dd class="col-7">{{ optional($showAcademicYear->tanggal_mulai)->format('d F Y') ?? '-' }}</dd>

                                    <dt class="col-5 text-muted">Tanggal Selesai</dt>
                                    <dd class="col-7">{{ optional($showAcademicYear->tanggal_selesai)->format('d F Y') ?? '-' }}</dd>
                                </dl>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <h6 class="mb-2">Statistik</h6>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body text-center">
                                            <div class="text-muted small mb-1">Total Kelas</div>
                                            <div class="h5 mb-0">{{ $showStatistics['total_kelas'] ?? 0 }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body text-center">
                                            <div class="text-muted small mb-1">Total Siswa</div>
                                            <div class="h5 mb-0">{{ $showStatistics['total_siswa'] ?? 0 }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body text-center">
                                            <div class="text-muted small mb-1">Mata Pelajaran</div>
                                            <div class="h5 mb-0">{{ $showStatistics['total_mapel'] ?? 0 }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body text-center">
                                            <div class="text-muted small mb-1">Ujian / Evaluasi</div>
                                            <div class="h5 mb-0">{{ $showStatistics['total_ujian'] ?? 0 }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endif
