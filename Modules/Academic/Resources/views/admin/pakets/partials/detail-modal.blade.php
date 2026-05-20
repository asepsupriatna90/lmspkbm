@if(isset($showPaket))
<div class="modal fade" id="paketShowModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Paket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <dl class="row">
          <dt class="col-sm-3">Nama</dt>
          <dd class="col-sm-9">{{ $showPaket->nama }}</dd>

          <dt class="col-sm-3">Kode</dt>
          <dd class="col-sm-9"><code class="bg-light px-2 py-1 rounded small">{{ $showPaket->kode }}</code></dd>

          <dt class="col-sm-3">Jumlah Kelas</dt>
          <dd class="col-sm-9">{{ $showPaket->kelas->count() ?? 0 }}</dd>
        </dl>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endif