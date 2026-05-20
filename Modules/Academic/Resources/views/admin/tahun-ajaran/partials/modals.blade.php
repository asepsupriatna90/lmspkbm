<div class="modal fade" id="modal-create-tahun" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Tahun Ajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @include('academic::admin.tahun-ajaran.partials.form', ['mode' => 'create'])
            </div>
        </div>
    </div>
</div>

@foreach($tahunAjarans as $ta)
    <div class="modal fade" id="modal-edit-tahun-{{ $ta->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Tahun Ajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @include('academic::admin.tahun-ajaran.partials.form', ['mode' => 'edit', 'tahunAjaran' => $ta])
                </div>
            </div>
        </div>
    </div>
@endforeach
