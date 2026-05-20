<!-- Create Modal -->
<div class="modal fade" id="scheduleCreateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Buat Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ route('admin.schedules.store') }}">
        @csrf
        <div class="modal-body">
          <x-form-input name="day" label="Hari" required />
          <x-form-input name="name" label="Nama Jadwal" required />
          <x-form-input name="start_time" label="Jam Mulai (HH:MM)" required />
          <x-form-input name="end_time" label="Jam Selesai (HH:MM)" required />
          <x-form-textarea name="description" label="Deskripsi" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="scheduleEditModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ isset($selectedSchedule) ? route('admin.schedules.update', $selectedSchedule) : '#' }}">
        @csrf
        @if(isset($selectedSchedule)) @method('PUT') @endif
        <div class="modal-body">
          <x-form-input name="day" label="Hari" :value="$selectedSchedule->day ?? ''" required />
          <x-form-input name="name" label="Nama Jadwal" :value="$selectedSchedule->name ?? ''" required />
          <x-form-input name="start_time" label="Jam Mulai (HH:MM)" :value="$selectedSchedule->start_time ?? ''" required />
          <x-form-input name="end_time" label="Jam Selesai (HH:MM)" :value="$selectedSchedule->end_time ?? ''" required />
          <x-form-textarea name="description" label="Deskripsi" :value="$selectedSchedule->description ?? ''" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="scheduleViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @if(empty($selectedSchedule) && empty($showSchedule))
          <p class="text-muted">Data tidak tersedia.</p>
        @else
          @php $s = $showSchedule ?? $selectedSchedule; @endphp
          <div class="mb-2"><strong>Hari:</strong> {{ $s->day }}</div>
          <div class="mb-2"><strong>Nama:</strong> {{ $s->name }}</div>
          <div class="mb-2"><strong>Jam Mulai:</strong> {{ $s->start_time }}</div>
          <div class="mb-2"><strong>Jam Selesai:</strong> {{ $s->end_time }}</div>
          <div class="mb-2"><strong>Deskripsi:</strong> {{ $s->description }}</div>
        @endif
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
