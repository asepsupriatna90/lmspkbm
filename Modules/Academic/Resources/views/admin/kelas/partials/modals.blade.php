<!-- Create Modal -->
<div class="modal fade" id="kelasCreateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Form Kelas Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('admin.academic.kelas.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-input name="name" label="Nama Kelas" :value="old('name')" required />
                </div>

                <div class="col-12 col-md-6">
                    <x-form-select
                        name="paket_id"
                        label="Paket"
                        :options="$pakets->pluck('nama','id')->toArray()"
                        :value="old('paket_id')"
                        required
                    />
                </div>

                <div class="col-12 col-md-6">
                    <x-form-select
                        name="semester_id"
                        label="Semester"
                        :options="$semesters->pluck('nama','id')->toArray()"
                        :value="old('semester_id')"
                        required
                    />
                </div>

                <div class="col-12 col-md-6">
                    <x-form-select
                        name="tutor_id"
                        label="Tutor"
                        :options="$tutors->mapWithKeys(fn($tutor)=>[$tutor->id => $tutor->user->name ?? 'Tutor #'.$tutor->id])->toArray()"
                        :value="old('tutor_id')"
                        placeholder="Pilih Tutor (Opsional)"
                    />
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Kelas</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

@if(isset($selectedKelas))
<!-- Edit Modal -->
<div class="modal fade" id="kelasEditModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Kelas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('admin.academic.kelas.update', $selectedKelas) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-input name="name" label="Nama Kelas" :value="old('name', $selectedKelas->name)" required />
                </div>

                <div class="col-12 col-md-6">
                    <x-form-select
                        name="paket_id"
                        label="Paket"
                        :options="$pakets->pluck('nama','id')->toArray()"
                        :value="old('paket_id', $selectedKelas->paket_id)"
                        required
                    />
                </div>

                <div class="col-12 col-md-6">
                    <x-form-select
                        name="semester_id"
                        label="Semester"
                        :options="$semesters->pluck('nama','id')->toArray()"
                        :value="old('semester_id', $selectedKelas->semester_id)"
                        required
                    />
                </div>

                <div class="col-12 col-md-6">
                    <x-form-select
                        name="tutor_id"
                        label="Tutor"
                        :options="$tutors->mapWithKeys(fn($tutor)=>[$tutor->id => $tutor->user->name ?? 'Tutor #'.$tutor->id])->toArray()"
                        :value="old('tutor_id', $selectedKelas->tutor_id)"
                        placeholder="Pilih Tutor (Opsional)"
                    />
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Perbarui Kelas</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endif

@if(isset($selectedKelas))
<!-- Show Modal -->
<div class="modal fade" id="kelasShowModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Kelas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <dl class="row row-cols-1 row-cols-md-2 g-3">
            <div>
                <dt class="text-sm font-medium text-gray-500">Nama Kelas</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $selectedKelas->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Paket</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $selectedKelas->paket->nama ?? 'N/A' }} @if($selectedKelas->paket && $selectedKelas->paket->kode)<span class="text-gray-500">({{ $selectedKelas->paket->kode }})</span>@endif</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Semester</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $selectedKelas->semester->nama ?? 'N/A' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Tutor</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $selectedKelas->tutor->name ?? 'Belum ditentukan' }}</dd>
            </div>
        </dl>
      </div>
    </div>
  </div>
</div>
@endif
