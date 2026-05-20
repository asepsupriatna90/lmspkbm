@extends('layouts.app')

@section('title', $title ?? 'Akademik')

@section('content')
    @php
        $overview = $overview ?? [];
        $table = $table ?? '';
        $records = $records ?? collect();
    @endphp

    <div class="mb-4">
        <div class="card mb-3">
            <div class="card-body">
                <p class="text-sm text-uppercase text-muted">Academic Core</p>
                <h1 class="mt-2 h3 fw-semibold">{{ $headline ?? $title ?? 'Akademik' }}</h1>
                <p class="mt-2 small text-muted">Hierarki akademik menjadi referensi utama untuk LMS, CBT, CMS, dan reporting.</p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <p class="small text-muted mb-1">Tahun Aktif</p>
                        <p class="mb-0 fw-semibold">{{ optional($overview['activeYear'] ?? null)->nama ?? 'Belum Aktif' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <p class="small text-muted mb-1">Semester Aktif</p>
                        <p class="mb-0 fw-semibold">{{ optional($overview['activeSemester'] ?? null)->nama ?? 'Belum Aktif' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <p class="small text-muted mb-1">Total Data</p>
                        <p class="mb-0 fw-semibold">{{ $table }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <p class="small text-muted mb-1">Mode</p>
                        <p class="mb-0 fw-semibold">Read-only overview</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modals and JS handlers per section --}}
        @if($section === 'paket')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-paket', function () {
                        const modalEl = document.getElementById('modal-create-paket');
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });

                    window.addEventListener('open-edit-paket', function (e) {
                        const id = e.detail?.id;
                        const modalEl = document.getElementById('modal-edit-paket-' + id);
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                });
            </script>

            <!-- Create Paket Modal (Bootstrap) -->
            <div class="modal fade" id="modal-create-paket" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Paket</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ Route::has('admin.academic.paket.store') ? route('admin.academic.paket.store') : '#' }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input name="nama" type="text" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kode</label>
                                    <input name="kode" type="text" class="form-control">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Paket Modals (Bootstrap) -->
            @foreach($records as $r)
                <div class="modal fade" id="modal-edit-paket-{{ $r->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Paket</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ Route::has('admin.academic.paket.update') ? route('admin.academic.paket.update', $r->id) : '#' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama</label>
                                        <input name="nama" type="text" class="form-control" value="{{ $r->nama }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kode</label>
                                        <input name="kode" type="text" class="form-control" value="{{ $r->kode }}">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        @if($section === 'semester')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-semester', function () {
                        const modalEl = document.getElementById('modal-create-semester');
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });

                    window.addEventListener('open-edit-semester', function (e) {
                        const id = e.detail?.id;
                        const modalEl = document.getElementById('modal-edit-semester-' + id);
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                });
            </script>

            <!-- Create Semester Modal (Bootstrap) -->
            <div class="modal fade" id="modal-create-semester" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Semester</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ Route::has('admin.academic.semester.store') ? route('admin.academic.semester.store') : '#' }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input name="nama" type="text" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tahun Ajaran</label>
                                    <select name="tahun_ajaran_id" class="form-select" required>
                                        @foreach($tahunAjarans ?? [] as $ta)
                                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Semester Modals (Bootstrap) -->
            @foreach($records as $r)
                <div class="modal fade" id="modal-edit-semester-{{ $r->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Semester</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ Route::has('admin.academic.semester.update') ? route('admin.academic.semester.update', $r->id) : '#' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama</label>
                                        <input name="nama" type="text" class="form-control" value="{{ $r->nama }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tahun Ajaran</label>
                                        <select name="tahun_ajaran_id" class="form-select" required>
                                            @foreach($tahunAjarans ?? [] as $ta)
                                                <option value="{{ $ta->id }}" {{ $r->tahun_ajaran_id == $ta->id ? 'selected' : '' }}>{{ $ta->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        @if($section === 'tahun-ajaran')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-tahun', function () {
                        const modalEl = document.getElementById('modal-create-tahun');
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });

                    window.addEventListener('open-edit-tahun', function (e) {
                        const id = e.detail?.id;
                        const modalEl = document.getElementById('modal-edit-tahun-' + id);
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                });
            </script>

            <!-- Create Tahun Modal (Bootstrap) -->
            <div class="modal fade" id="modal-create-tahun" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Tahun Ajaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ Route::has('admin.academic.tahun-ajaran.store') ? route('admin.academic.tahun-ajaran.store') : '#' }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input name="nama" type="text" class="form-control" required>
                                </div>
                                <div class="form-check mb-3">
                                    <input name="status_aktif" class="form-check-input" type="checkbox" id="status_create">
                                    <label class="form-check-label" for="status_create">Aktif</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @foreach($records as $r)
                <div class="modal fade" id="modal-edit-tahun-{{ $r->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Tahun Ajaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ Route::has('admin.academic.tahun-ajaran.update') ? route('admin.academic.tahun-ajaran.update', $r->id) : '#' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama</label>
                                        <input name="nama" type="text" class="form-control" value="{{ $r->nama }}" required>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input name="status_aktif" class="form-check-input" type="checkbox" id="status_edit_{{ $r->id }}" {{ $r->status_aktif ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_edit_{{ $r->id }}">Aktif</label>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Kelas handlers & modals (Bootstrap) --}}
        @if($section === 'kelas')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-kelas', function () {
                        const modalEl = document.getElementById('modal-create-kelas');
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });

                    window.addEventListener('open-edit-kelas', function (e) {
                        const id = e.detail?.id;
                        const modalEl = document.getElementById('modal-edit-kelas-' + id);
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                });
            </script>

            <!-- Create Kelas Modal (Bootstrap) -->
            <div class="modal fade" id="modal-create-kelas" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Kelas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ Route::has('admin.academic.kelas.store') ? route('admin.academic.kelas.store') : '#' }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input name="nama" type="text" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Paket</label>
                                    <select name="paket_id" class="form-select" required>
                                        @foreach($pakets ?? [] as $p)
                                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Semester</label>
                                    <select name="semester_id" class="form-select" required>
                                        @foreach($semesters ?? [] as $s)
                                            <option value="{{ $s->id }}">{{ $s->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tutor</label>
                                    <select name="tutor_id" class="form-select">
                                        <option value="">- Pilih Tutor -</option>
                                        @foreach($tutors ?? [] as $t)
                                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Kelas Modals (Bootstrap) -->
            @foreach($records as $r)
                <div class="modal fade" id="modal-edit-kelas-{{ $r->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Kelas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ Route::has('admin.academic.kelas.update') ? route('admin.academic.kelas.update', $r->id) : '#' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama</label>
                                        <input name="nama" type="text" class="form-control" value="{{ $r->nama }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Paket</label>
                                        <select name="paket_id" class="form-select" required>
                                            @foreach($pakets ?? [] as $p)
                                                <option value="{{ $p->id }}" {{ $r->paket_id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Semester</label>
                                        <select name="semester_id" class="form-select" required>
                                            @foreach($semesters ?? [] as $s)
                                                <option value="{{ $s->id }}" {{ $r->semester_id == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tutor</label>
                                        <select name="tutor_id" class="form-select">
                                            <option value="">- Pilih Tutor -</option>
                                            @foreach($tutors ?? [] as $t)
                                                <option value="{{ $t->id }}" {{ $r->tutor_id == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Mapel handlers & modals (Bootstrap) --}}
        @if($section === 'mapel')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-mapel', function () {
                        const modalEl = document.getElementById('modal-create-mapel');
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                    window.addEventListener('open-edit-mapel', function (e) {
                        const id = e.detail?.id;
                        const modalEl = document.getElementById('modal-edit-mapel-' + id);
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                });
            </script>
            <div class="modal fade" id="modal-create-mapel" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Mata Pelajaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ Route::has('admin.academic.mapel.store') ? route('admin.academic.mapel.store') : '#' }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input name="name" type="text" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kode</label>
                                    <input name="code" type="text" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tipe</label>
                                    <input name="type" type="text" class="form-control" placeholder="Wajib/Pilihan">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @foreach($records as $r)
                <div class="modal fade" id="modal-edit-mapel-{{ $r->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Mata Pelajaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ Route::has('admin.academic.mapel.update') ? route('admin.academic.mapel.update', $r->id) : '#' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama</label>
                                        <input name="name" type="text" class="form-control" value="{{ $r->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kode</label>
                                        <input name="code" type="text" class="form-control" value="{{ $r->code }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tipe</label>
                                        <input name="type" type="text" class="form-control" value="{{ $r->type }}">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Jadwal handlers & modals (Bootstrap) --}}
        @if($section === 'jadwal')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-jadwal', function () {
                        const modalEl = document.getElementById('modal-create-jadwal');
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                    window.addEventListener('open-edit-jadwal', function (e) {
                        const id = e.detail?.id;
                        const modalEl = document.getElementById('modal-edit-jadwal-' + id);
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                });
            </script>
            <div class="modal fade" id="modal-create-jadwal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Jadwal</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ Route::has('admin.academic.jadwal.store') ? route('admin.academic.jadwal.store') : '#' }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Kelas</label>
                                    <select name="classroom_id" class="form-select" required>
                                        @foreach($kelas ?? [] as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Mapel</label>
                                    <select name="subject_id" class="form-select" required>
                                        @foreach($subjects ?? [] as $s)
                                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Hari</label>
                                    <select name="day_of_week" class="form-select" required>
                                        <option value="monday">Senin</option>
                                        <option value="tuesday">Selasa</option>
                                        <option value="wednesday">Rabu</option>
                                        <option value="thursday">Kamis</option>
                                        <option value="friday">Jumat</option>
                                        <option value="saturday">Sabtu</option>
                                    </select>
                                </div>
                                <div class="row g-2">
                                    <div class="col">
                                        <label class="form-label">Jam Mulai</label>
                                        <input name="start_time" type="time" class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <label class="form-label">Jam Selesai</label>
                                        <input name="end_time" type="time" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @foreach($records as $r)
                <div class="modal fade" id="modal-edit-jadwal-{{ $r->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Jadwal</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                                <form action="{{ Route::has('admin.academic.jadwal.update') ? route('admin.academic.jadwal.update', $r->id) : '#' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Kelas</label>
                                        <select name="classroom_id" class="form-select" required>
                                            @foreach($kelas ?? [] as $k)
                                                <option value="{{ $k->id }}" {{ $r->classroom_id == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Mapel</label>
                                        <select name="subject_id" class="form-select" required>
                                            @foreach($subjects ?? [] as $s)
                                                <option value="{{ $s->id }}" {{ $r->subject_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Hari</label>
                                        <select name="day_of_week" class="form-select" required>
                                            <option value="monday" {{ $r->day_of_week == 'monday' ? 'selected' : '' }}>Senin</option>
                                            <option value="tuesday" {{ $r->day_of_week == 'tuesday' ? 'selected' : '' }}>Selasa</option>
                                            <option value="wednesday" {{ $r->day_of_week == 'wednesday' ? 'selected' : '' }}>Rabu</option>
                                            <option value="thursday" {{ $r->day_of_week == 'thursday' ? 'selected' : '' }}>Kamis</option>
                                            <option value="friday" {{ $r->day_of_week == 'friday' ? 'selected' : '' }}>Jumat</option>
                                            <option value="saturday" {{ $r->day_of_week == 'saturday' ? 'selected' : '' }}>Sabtu</option>
                                        </select>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col">
                                            <label class="form-label">Jam Mulai</label>
                                            <input name="start_time" type="time" class="form-control" value="{{ $r->start_time }}" required>
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Jam Selesai</label>
                                            <input name="end_time" type="time" class="form-control" value="{{ $r->end_time }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Kalender handlers & modals (Bootstrap) --}}
        @if($section === 'kalender')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-kalender', function () {
                        const modalEl = document.getElementById('modal-create-kalender');
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                    window.addEventListener('open-edit-kalender', function (e) {
                        const id = e.detail?.id;
                        const modalEl = document.getElementById('modal-edit-kalender-' + id);
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                });
            </script>
            <div class="modal fade" id="modal-create-kalender" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Event Akademik</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ Route::has('admin.academic.kalender.store') ? route('admin.academic.kalender.store') : '#' }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Judul</label>
                                    <input name="title" type="text" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tahun Ajaran</label>
                                    <select name="tahun_ajaran_id" class="form-select" required>
                                        @foreach($tahunAjarans ?? [] as $ta)
                                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Semester</label>
                                    <select name="semester_id" class="form-select">
                                        <option value="">- Pilih Semester -</option>
                                        @foreach($semesters ?? [] as $s)
                                            <option value="{{ $s->id }}">{{ $s->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tanggal</label>
                                    <input name="event_date" type="date" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea name="description" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @foreach($records as $r)
                <div class="modal fade" id="modal-edit-kalender-{{ $r->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Event Akademik</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ Route::has('admin.academic.kalender.update') ? route('admin.academic.kalender.update', $r->id) : '#' }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Judul</label>
                                        <input name="title" type="text" class="form-control" value="{{ $r->title }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tahun Ajaran</label>
                                        <select name="tahun_ajaran_id" class="form-select" required>
                                            @foreach($tahunAjarans ?? [] as $ta)
                                                <option value="{{ $ta->id }}" {{ $r->tahun_ajaran_id == $ta->id ? 'selected' : '' }}>{{ $ta->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Semester</label>
                                        <select name="semester_id" class="form-select">
                                            <option value="">- Pilih Semester -</option>
                                            @foreach($semesters ?? [] as $s)
                                                <option value="{{ $s->id }}" {{ $r->semester_id == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal</label>
                                        <input name="event_date" type="date" class="form-control" value="{{ $r->event_date ?? $r->start_date }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Keterangan</label>
                                        <textarea name="description" class="form-control" rows="2">{{ $r->description }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        <div class="rounded-3xl bg-white p-6 shadow-sm overflow-hidden">
            <div class="d-flex align-items-center justify-content-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Data {{ $title ?? 'Akademik' }}</h2>
                    <p class="text-sm text-slate-500">Tampilan data aktif pada struktur akademik ini.</p>
                </div>
                <span class="rounded-full bg-slate-100 px-4 py-2 text-sm text-slate-600">{{ $records->count() }} baris</span>
            </div>

            <form method="GET" class="mt-4 mb-6 rounded-2xl bg-light p-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-8">
                        <label for="search" class="form-label visually-hidden">Cari data</label>
                        <input id="search" name="q" type="text" value="{{ request('q') }}" placeholder="Cari {{ strtolower($title) }}..." class="form-control">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-dark">Cari</button>
                        @if (request('q'))
                            <a href="{{ url()->current() }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                        @if($section === 'semester')
                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-create-semester'))" class="btn btn-success ms-auto">Tambah Semester</button>
                        @endif
                    </div>
                </div>
            </form>

            <div class="mt-4 overflow-x-auto">
                @if($section === 'tahun-ajaran')
                    <div class="mb-4 d-flex justify-content-end">
                        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-create-tahun'))" class="btn btn-success">Tambah Tahun Ajaran</button>
                    </div>
                @endif
                @if($section === 'paket')
                    <div class="mb-4 d-flex justify-content-end">
                        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-create-paket'))" class="btn btn-success">Tambah Paket</button>
                    </div>
                @endif
                @if($section === 'kelas')
                    <div class="mb-4 d-flex justify-content-end">
                        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-create-kelas'))" class="btn btn-success">Tambah Kelas</button>
                    </div>
                @endif
                @if($section === 'mapel')
                    <div class="mb-4 d-flex justify-content-end">
                        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-create-mapel'))" class="btn btn-success">Tambah Mapel</button>
                    </div>
                @endif
                @if($section === 'jadwal')
                    <div class="mb-4 d-flex justify-content-end">
                        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-create-jadwal'))" class="btn btn-success">Tambah Jadwal</button>
                    </div>
                @endif
                @if($section === 'kalender')
                    <div class="mb-4 d-flex justify-content-end">
                        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-create-kalender'))" class="btn btn-success">Tambah Event</button>
                    </div>
                @endif

                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">
                        <tr>
                            @if($section === 'tahun-ajaran')
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Mulai</th>
                                <th class="px-4 py-3">Selesai</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @elseif($section === 'semester')
                                <th class="px-4 py-3">Semester</th>
                                <th class="px-4 py-3">Tahun Ajaran</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Periode</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @elseif($section === 'paket')
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Kode</th>
                                <th class="px-4 py-3">Kelas</th>
                                <th class="px-4 py-3">Aktif</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @elseif($section === 'kelas')
                                <th class="px-4 py-3">Kelas</th>
                                <th class="px-4 py-3">Paket</th>
                                <th class="px-4 py-3">Semester</th>
                                <th class="px-4 py-3">Tutor</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @elseif($section === 'mapel')
                                <th class="px-4 py-3">Mapel</th>
                                <th class="px-4 py-3">Kode</th>
                                <th class="px-4 py-3">Tipe</th>
                                <th class="px-4 py-3">Relasi Kelas</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @elseif($section === 'jadwal')
                                <th class="px-4 py-3">Kelas</th>
                                <th class="px-4 py-3">Mapel</th>
                                <th class="px-4 py-3">Hari</th>
                                <th class="px-4 py-3">Jam</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @elseif($section === 'kalender')
                                <th class="px-4 py-3">Judul</th>
                                <th class="px-4 py-3">Tahun Ajaran</th>
                                <th class="px-4 py-3">Semester</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-sm text-slate-700">
                        @forelse($records as $record)
                            <tr>
                                @if($section === 'tahun-ajaran')
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $record->nama }}</td>
                                    <td class="px-4 py-3">{{ data_get($record, 'status_aktif') ? 'Aktif' : (data_get($record, 'status') ?? 'Nonaktif') }}</td>
                                    <td class="px-4 py-3">{{ data_get($record, 'tanggal_mulai') ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ data_get($record, 'tanggal_selesai') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-edit-tahun',{detail:{id: {{ $record->id }}}}))" class="btn btn-sm btn-primary">Edit</button>
                                            <form action="{{ Route::has('admin.academic.tahun-ajaran.destroy') ? route('admin.academic.tahun-ajaran.destroy', $record->id) : '#' }}" method="POST" onsubmit="return confirm('Hapus tahun ajaran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-red-500 px-3 py-1 text-sm text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @elseif($section === 'semester')
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $record->nama }}</td>
                                    <td class="px-4 py-3">{{ optional($record->tahunAjaran)->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $record->status ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $record->tanggal_mulai ?? '-' }} - {{ $record->tanggal_selesai ?? '-' }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-edit-semester',{detail:{id: {{ $record->id }}}}))" class="btn btn-sm btn-primary">Edit</button>
                                            <form action="{{ Route::has('admin.academic.semester.destroy') ? route('admin.academic.semester.destroy', $record->id) : '#' }}" method="POST" onsubmit="return confirm('Hapus semester ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-red-500 px-3 py-1 text-sm text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @elseif($section === 'paket')
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $record->nama }}</td>
                                    <td class="px-4 py-3">{{ $record->kode }}</td>
                                    <td class="px-4 py-3">{{ $record->kelas_count ?? 0 }}</td>
                                    <td class="px-4 py-3">{{ $record->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-edit-paket',{detail:{id: {{ $record->id }}}}))" class="btn btn-sm btn-primary">Edit</button>
                                            <form action="{{ Route::has('admin.academic.paket.destroy') ? route('admin.academic.paket.destroy', $record->id) : '#' }}" method="POST" onsubmit="return confirm('Hapus paket ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-red-500 px-3 py-1 text-sm text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @elseif($section === 'kelas')
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $record->nama }}</td>
                                    <td class="px-4 py-3">{{ optional($record->paket)->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ optional($record->semester)->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ optional($record->tutor)->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-edit-kelas',{detail:{id: {{ $record->id }}}}))" class="btn btn-sm btn-primary">Edit</button>
                                            <form action="{{ Route::has('admin.academic.kelas.destroy') ? route('admin.academic.kelas.destroy', $record->id) : '#' }}" method="POST" onsubmit="return confirm('Hapus kelas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-red-500 px-3 py-1 text-sm text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @elseif($section === 'mapel')
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $record->name }}</td>
                                    <td class="px-4 py-3">{{ $record->code }}</td>
                                    <td class="px-4 py-3">{{ $record->type }}</td>
                                    <td class="px-4 py-3">{{ $record->classroom_subjects_count ?? 0 }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-edit-mapel',{detail:{id: {{ $record->id }}}}))" class="btn btn-sm btn-primary">Edit</button>
                                            <form action="{{ Route::has('admin.academic.mapel.destroy') ? route('admin.academic.mapel.destroy', $record->id) : '#' }}" method="POST" onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-red-500 px-3 py-1 text-sm text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @elseif($section === 'jadwal')
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ optional($record->classroom)->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ optional($record->subject)->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ ucfirst($record->day_of_week) }}</td>
                                    <td class="px-4 py-3">{{ $record->start_time }} - {{ $record->end_time }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-edit-jadwal',{detail:{id: {{ $record->id }}}}))" class="btn btn-sm btn-primary">Edit</button>
                                            <form action="{{ Route::has('admin.academic.jadwal.destroy') ? route('admin.academic.jadwal.destroy', $record->id) : '#' }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-red-500 px-3 py-1 text-sm text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @elseif($section === 'kalender')
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $record->title }}</td>
                                    <td class="px-4 py-3">{{ optional($record->tahunAjaran)->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ optional($record->semester)->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $record->event_date ?? $record->start_date }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-edit-kalender',{detail:{id: {{ $record->id }}}}))" class="btn btn-sm btn-primary">Edit</button>
                                            <form action="{{ Route::has('admin.academic.kalender.destroy') ? route('admin.academic.kalender.destroy', $record->id) : '#' }}" method="POST" onsubmit="return confirm('Hapus event akademik ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-red-500 px-3 py-1 text-sm text-white">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada data untuk {{ $title ?? 'bagian ini' }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
