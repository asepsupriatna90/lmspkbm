<!-- Create Modal -->
<div class="modal fade" id="calendarCreateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Buat Kalender Akademik</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ Route::has('admin.academic-calendars.store') ? route('admin.academic-calendars.store') : '#' }}">
        @csrf
        <div class="modal-body">
          <x-form-select name="tahun_ajaran_id" label="Tahun Ajaran" :options="$tahunAjarans ?? []" required />
          <x-form-select name="semester_id" label="Semester" :options="$semesters ?? []" required />
          <x-form-input name="title" label="Judul" required />
          <x-form-input name="start_date" label="Tanggal Mulai" type="date" required />
          <x-form-input name="end_date" label="Tanggal Selesai" type="date" required />
          <x-form-select name="type" label="Tipe" :options="['libur'=>'Libur','ujian'=>'Ujian','kegiatan'=>'Kegiatan']" required />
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
<div class="modal fade" id="calendarEditModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Kalender Akademik</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="{{ (isset($selectedCalendar) && Route::has('admin.academic-calendars.update')) ? route('admin.academic-calendars.update', $selectedCalendar) : '#' }}">
        @csrf
        @if(isset($selectedCalendar)) @method('PUT') @endif
        <div class="modal-body">
          <x-form-select name="tahun_ajaran_id" label="Tahun Ajaran" :options="$tahunAjarans ?? []" :value="$selectedCalendar->tahun_ajaran_id ?? ''" required />
          <x-form-select name="semester_id" label="Semester" :options="$semesters ?? []" :value="$selectedCalendar->semester_id ?? ''" required />
          <x-form-input name="title" label="Judul" :value="$selectedCalendar->title ?? ''" required />
          <x-form-input name="start_date" label="Tanggal Mulai" type="date" :value="$selectedCalendar->start_date ?? ''" required />
          <x-form-input name="end_date" label="Tanggal Selesai" type="date" :value="$selectedCalendar->end_date ?? ''" required />
          <x-form-select name="type" label="Tipe" :options="['libur'=>'Libur','ujian'=>'Ujian','kegiatan'=>'Kegiatan']" :value="$selectedCalendar->type ?? ''" required />
          <x-form-textarea name="description" label="Deskripsi" :value="$selectedCalendar->description ?? ''" />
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
<div class="modal fade" id="calendarViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Kalender</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @php $c = $showCalendar ?? $selectedCalendar ?? null; @endphp
        @if(!$c)
          <p class="text-muted">Data tidak tersedia.</p>
        @else
          <div class="mb-2"><strong>Tahun Ajaran:</strong> {{ $c->tahun_ajaran_id }}</div>
          <div class="mb-2"><strong>Semester:</strong> {{ $c->semester_id }}</div>
          <div class="mb-2"><strong>Judul:</strong> {{ $c->title }}</div>
          <div class="mb-2"><strong>Tanggal Mulai:</strong> {{ $c->start_date }}</div>
          <div class="mb-2"><strong>Tanggal Selesai:</strong> {{ $c->end_date }}</div>
          <div class="mb-2"><strong>Tipe:</strong> {{ $c->type }}</div>
          <div class="mb-2"><strong>Deskripsi:</strong> {{ $c->description }}</div>
        @endif
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
