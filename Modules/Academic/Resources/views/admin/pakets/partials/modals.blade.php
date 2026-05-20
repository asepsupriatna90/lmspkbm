<!-- Create Modal -->
<div class="modal fade" id="paketCreateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Buat Paket Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @include('academic::admin.pakets.partials.form', [
            'action' => route('admin.academic.paket.store'),
            'method' => 'POST',
            'formId' => 'paketCreateForm'
        ])
      </div>
    </div>
  </div>
</div>

@if(isset($selectedPaket))
<!-- Edit Modal -->
<div class="modal fade" id="paketEditModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Paket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @include('academic::admin.pakets.partials.form', [
            'action' => route('admin.academic.paket.update', $selectedPaket),
            'method' => 'PUT',
            'formId' => 'paketEditForm',
            'paket' => $selectedPaket
        ])
      </div>
    </div>
  </div>
</div>
@endif