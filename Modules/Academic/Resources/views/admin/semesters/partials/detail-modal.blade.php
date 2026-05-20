@if(!empty($showSemester))
    <div class="modal fade" id="modal-show-semester" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Semester</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <dl class="row">
                        <dt class="col-4 text-muted">Nama</dt>
                        <dd class="col-8">{{ $showSemester->nama }}</dd>

                        <dt class="col-4 text-muted">Tahun Ajaran</dt>
                        <dd class="col-8">{{ $showSemester->tahunAjaran->nama ?? 'N/A' }}</dd>

                        <dt class="col-4 text-muted">Periode</dt>
                        <dd class="col-8">{{ optional($showSemester->tanggal_mulai)->format('d F Y') }} - {{ optional($showSemester->tanggal_selesai)->format('d F Y') }}</dd>

                        <dt class="col-4 text-muted">Status</dt>
                        <dd class="col-8">
                            @if($showSemester->status === 'active')
                                <span class="badge bg-success">Aktif</span>
                            @elseif($showSemester->status === 'completed')
                                <span class="badge bg-primary">Selesai</span>
                            @elseif($showSemester->status === 'archived')
                                <span class="badge bg-secondary">Arsip</span>
                            @else
                                <span class="badge bg-warning text-dark">Draft</span>
                            @endif
                        </dd>
                    </dl>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endif
