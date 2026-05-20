@php $mode = $mode ?? 'create'; @endphp
<div class="d-flex justify-content-end gap-2 mt-3">
    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
    <button type="submit" class="btn btn-primary">{{ $mode === 'edit' ? 'Perbarui' : 'Simpan' }}</button>
</div>
