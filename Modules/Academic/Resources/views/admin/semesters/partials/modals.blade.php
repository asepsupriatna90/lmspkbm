<div class="modal fade" id="modal-create-semester" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Semester</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @include('academic::admin.semesters.partials.form', ['mode' => 'create'])
            </div>
        </div>
    </div>
</div>

@foreach($semesters as $s)
    <div class="modal fade" id="modal-edit-semester-{{ $s->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Semester</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @include('academic::admin.semesters.partials.form', ['mode' => 'edit', 'semester' => $s])
                </div>
            </div>
        </div>
    </div>
@endforeach
