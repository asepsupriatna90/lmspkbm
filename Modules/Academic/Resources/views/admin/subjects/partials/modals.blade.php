<div class="modal fade" id="subjectCreateModal" tabindex="-1" aria-labelledby="subjectCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="subjectCreateModalLabel">Tambah Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @include('academic::admin.subjects.partials.form', [
                    'action' => route('admin.subjects.store'),
                    'method' => 'POST',
                    'submitLabel' => 'Simpan',
                ])
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="subjectEditModal" tabindex="-1" aria-labelledby="subjectEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="subjectEditModalLabel">Edit Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @includeWhen(isset($selectedSubject), 'academic::admin.subjects.partials.form', [
                    'action' => route('admin.subjects.update', $selectedSubject ?? null),
                    'method' => 'PUT',
                    'subject' => $selectedSubject ?? null,
                    'submitLabel' => 'Simpan Perubahan',
                ])
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="subjectViewModal" tabindex="-1" aria-labelledby="subjectViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="subjectViewModalLabel">Detail Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @if(isset($selectedSubject))
                    <div class="mb-3">
                        <strong>Kode</strong>
                        <div class="text-muted">{{ $selectedSubject->code }}</div>
                    </div>
                    <div class="mb-3">
                        <strong>Nama</strong>
                        <div class="text-muted">{{ $selectedSubject->name }}</div>
                    </div>
                    <div class="mb-3">
                        <strong>Deskripsi</strong>
                        <div class="text-muted">{{ $selectedSubject->description }}</div>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
