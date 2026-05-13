@extends('layouts.admin')

@section('title', $title ?? 'Akademik')

@section('content')
    @php
        $overview = $overview ?? [];
        $table = $table ?? '';
        $records = $records ?? collect();
    @endphp

    <div class="space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Academic Core</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">{{ $headline ?? $title ?? 'Akademik' }}</h1>
            <p class="mt-2 text-sm text-slate-500">Hierarki akademik menjadi referensi utama untuk LMS, CBT, CMS, dan reporting.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Tahun Aktif</p>
                <p class="mt-2 font-semibold text-slate-900">{{ optional($overview['activeYear'] ?? null)->nama ?? 'Belum Aktif' }}</p>
            </div>

            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Semester Aktif</p>
                <p class="mt-2 font-semibold text-slate-900">{{ optional($overview['activeSemester'] ?? null)->nama ?? 'Belum Aktif' }}</p>
            </div>

            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Data</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $table }}</p>
            </div>

            <div class="rounded-3xl bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Mode</p>
                <p class="mt-2 font-semibold text-slate-900">Read-only overview</p>
            </div>
        </div>

        {{-- Modals and JS handlers per section --}}
        @if($section === 'paket')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-paket', function () {
                        const modal = document.getElementById('modal-create-paket');
                        if (modal) modal.classList.remove('hidden');
                    });

                    window.addEventListener('open-edit-paket', function (e) {
                        const id = e.detail?.id;
                        const modal = document.getElementById('modal-edit-paket-' + id);
                        if (modal) modal.classList.remove('hidden');
                    });
                });
            </script>

            <!-- Create Paket Modal -->
            <div id="modal-create-paket" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                <div class="w-full max-w-md rounded-xl bg-white p-6">
                    <h3 class="mb-4 text-lg font-semibold">Tambah Paket</h3>
                    <form action="{{ route('admin.academic.paket.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                            <input name="nama" type="text" class="w-full rounded-md border px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Kode</label>
                            <input name="kode" type="text" class="w-full rounded-md border px-3 py-2">
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('modal-create-paket').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Paket Modals -->
            @foreach($records as $r)
                <div id="modal-edit-paket-{{ $r->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                    <div class="w-full max-w-md rounded-xl bg-white p-6">
                        <h3 class="mb-4 text-lg font-semibold">Edit Paket</h3>
                        <form action="{{ route('admin.academic.paket.update', $r->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                                <input name="nama" type="text" class="w-full rounded-md border px-3 py-2" value="{{ $r->nama }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Kode</label>
                                <input name="kode" type="text" class="w-full rounded-md border px-3 py-2" value="{{ $r->kode }}">
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('modal-edit-paket-{{ $r->id }}').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif

        @if($section === 'semester')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-semester', function () {
                        const modal = document.getElementById('modal-create-semester');
                        if (modal) modal.classList.remove('hidden');
                    });

                    window.addEventListener('open-edit-semester', function (e) {
                        const id = e.detail?.id;
                        const modal = document.getElementById('modal-edit-semester-' + id);
                        if (modal) modal.classList.remove('hidden');
                    });
                });
            </script>

            <!-- Create Semester Modal -->
            <div id="modal-create-semester" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                <div class="w-full max-w-md rounded-xl bg-white p-6">
                    <h3 class="mb-4 text-lg font-semibold">Tambah Semester</h3>
                    <form action="{{ route('admin.academic.semester.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                            <input name="nama" type="text" class="w-full rounded-md border px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Tahun Ajaran</label>
                            <select name="tahun_ajaran_id" class="w-full rounded-md border px-3 py-2" required>
                                @foreach($tahunAjarans ?? [] as $ta)
                                    <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('modal-create-semester').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Semester Modals -->
            @foreach($records as $r)
                <div id="modal-edit-semester-{{ $r->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                    <div class="w-full max-w-md rounded-xl bg-white p-6">
                        <h3 class="mb-4 text-lg font-semibold">Edit Semester</h3>
                        <form action="{{ route('admin.academic.semester.update', $r->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                                <input name="nama" type="text" class="w-full rounded-md border px-3 py-2" value="{{ $r->nama }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Tahun Ajaran</label>
                                <select name="tahun_ajaran_id" class="w-full rounded-md border px-3 py-2" required>
                                    @foreach($tahunAjarans ?? [] as $ta)
                                        <option value="{{ $ta->id }}" {{ $r->tahun_ajaran_id == $ta->id ? 'selected' : '' }}>{{ $ta->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('modal-edit-semester-{{ $r->id }}').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif

        @if($section === 'tahun-ajaran')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-tahun', function () {
                        const modal = document.getElementById('modal-create-tahun');
                        if (modal) modal.classList.remove('hidden');
                    });

                    window.addEventListener('open-edit-tahun', function (e) {
                        const id = e.detail?.id;
                        const modal = document.getElementById('modal-edit-tahun-' + id);
                        if (modal) modal.classList.remove('hidden');
                    });
                });
            </script>

            <!-- Create Tahun Modal -->
            <div id="modal-create-tahun" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                <div class="w-full max-w-md rounded-xl bg-white p-6">
                    <h3 class="mb-4 text-lg font-semibold">Tambah Tahun Ajaran</h3>
                    <form action="{{ route('admin.academic.tahun-ajaran.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                            <input name="nama" type="text" class="w-full rounded-md border px-3 py-2" required>
                        </div>
                        <div class="mb-4 flex items-center gap-2">
                            <input name="status_aktif" type="checkbox" id="status_create">
                            <label for="status_create" class="text-sm text-slate-700">Aktif</label>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('modal-create-tahun').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

            @foreach($records as $r)
                <div id="modal-edit-tahun-{{ $r->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                    <div class="w-full max-w-md rounded-xl bg-white p-6">
                        <h3 class="mb-4 text-lg font-semibold">Edit Tahun Ajaran</h3>
                        <form action="{{ route('admin.academic.tahun-ajaran.update', $r->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                                <input name="nama" type="text" class="w-full rounded-md border px-3 py-2" value="{{ $r->nama }}" required>
                            </div>
                            <div class="mb-4 flex items-center gap-2">
                                <input name="status_aktif" type="checkbox" id="status_edit_{{ $r->id }}" {{ $r->status_aktif ? 'checked' : '' }}>
                                <label for="status_edit_{{ $r->id }}" class="text-sm text-slate-700">Aktif</label>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('modal-edit-tahun-{{ $r->id }}').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Kelas handlers & modals (can be present on kelas section) --}}
        @if($section === 'kelas')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-kelas', function () {
                        const modal = document.getElementById('modal-create-kelas');
                        if (modal) modal.classList.remove('hidden');
                    });

                    window.addEventListener('open-edit-kelas', function (e) {
                        const id = e.detail?.id;
                        const modal = document.getElementById('modal-edit-kelas-' + id);
                        if (modal) modal.classList.remove('hidden');
                    });
                });
            </script>

            <!-- Create Kelas Modal -->
            <div id="modal-create-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                <div class="w-full max-w-md rounded-xl bg-white p-6">
                    <h3 class="mb-4 text-lg font-semibold">Tambah Kelas</h3>
                    <form action="{{ route('admin.academic.kelas.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                            <input name="nama" type="text" class="w-full rounded-md border px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Paket</label>
                            <select name="paket_id" class="w-full rounded-md border px-3 py-2" required>
                                @foreach($pakets ?? [] as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Semester</label>
                            <select name="semester_id" class="w-full rounded-md border px-3 py-2" required>
                                @foreach($semesters ?? [] as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Tutor</label>
                            <select name="tutor_id" class="w-full rounded-md border px-3 py-2">
                                <option value="">- Pilih Tutor -</option>
                                @foreach($tutors ?? [] as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('modal-create-kelas').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Kelas Modals -->
            @foreach($records as $r)
                <div id="modal-edit-kelas-{{ $r->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                    <div class="w-full max-w-md rounded-xl bg-white p-6">
                        <h3 class="mb-4 text-lg font-semibold">Edit Kelas</h3>
                        <form action="{{ route('admin.academic.kelas.update', $r->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                                <input name="nama" type="text" class="w-full rounded-md border px-3 py-2" value="{{ $r->nama }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Paket</label>
                                <select name="paket_id" class="w-full rounded-md border px-3 py-2" required>
                                    @foreach($pakets ?? [] as $p)
                                        <option value="{{ $p->id }}" {{ $r->paket_id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Semester</label>
                                <select name="semester_id" class="w-full rounded-md border px-3 py-2" required>
                                    @foreach($semesters ?? [] as $s)
                                        <option value="{{ $s->id }}" {{ $r->semester_id == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Tutor</label>
                                <select name="tutor_id" class="w-full rounded-md border px-3 py-2">
                                    <option value="">- Pilih Tutor -</option>
                                    @foreach($tutors ?? [] as $t)
                                        <option value="{{ $t->id }}" {{ $r->tutor_id == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('modal-edit-kelas-{{ $r->id }}').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Mapel modals --}}
        @if($section === 'mapel')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-mapel', function () {
                        const modal = document.getElementById('modal-create-mapel');
                        if (modal) modal.classList.remove('hidden');
                    });
                    window.addEventListener('open-edit-mapel', function (e) {
                        const id = e.detail?.id;
                        const modal = document.getElementById('modal-edit-mapel-' + id);
                        if (modal) modal.classList.remove('hidden');
                    });
                });
            </script>
            <div id="modal-create-mapel" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                <div class="w-full max-w-md rounded-xl bg-white p-6">
                    <h3 class="mb-4 text-lg font-semibold">Tambah Mata Pelajaran</h3>
                    <form action="{{ route('admin.academic.mapel.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                            <input name="name" type="text" class="w-full rounded-md border px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Kode</label>
                            <input name="code" type="text" class="w-full rounded-md border px-3 py-2">
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Tipe</label>
                            <input name="type" type="text" class="w-full rounded-md border px-3 py-2" placeholder="Wajib/Pilihan">
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('modal-create-mapel').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
            @foreach($records as $r)
                <div id="modal-edit-mapel-{{ $r->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                    <div class="w-full max-w-md rounded-xl bg-white p-6">
                        <h3 class="mb-4 text-lg font-semibold">Edit Mata Pelajaran</h3>
                        <form action="{{ route('admin.academic.mapel.update', $r->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Nama</label>
                                <input name="name" type="text" class="w-full rounded-md border px-3 py-2" value="{{ $r->name }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Kode</label>
                                <input name="code" type="text" class="w-full rounded-md border px-3 py-2" value="{{ $r->code }}">
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Tipe</label>
                                <input name="type" type="text" class="w-full rounded-md border px-3 py-2" value="{{ $r->type }}">
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('modal-edit-mapel-{{ $r->id }}').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Jadwal modals --}}
        @if($section === 'jadwal')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-jadwal', function () {
                        const modal = document.getElementById('modal-create-jadwal');
                        if (modal) modal.classList.remove('hidden');
                    });
                    window.addEventListener('open-edit-jadwal', function (e) {
                        const id = e.detail?.id;
                        const modal = document.getElementById('modal-edit-jadwal-' + id);
                        if (modal) modal.classList.remove('hidden');
                    });
                });
            </script>
            <div id="modal-create-jadwal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                <div class="w-full max-w-md rounded-xl bg-white p-6">
                    <h3 class="mb-4 text-lg font-semibold">Tambah Jadwal</h3>
                    <form action="{{ route('admin.academic.jadwal.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
                            <select name="classroom_id" class="w-full rounded-md border px-3 py-2" required>
                                @foreach($kelas ?? [] as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Mapel</label>
                            <select name="subject_id" class="w-full rounded-md border px-3 py-2" required>
                                @foreach($subjects ?? [] as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Hari</label>
                            <select name="day_of_week" class="w-full rounded-md border px-3 py-2" required>
                                <option value="monday">Senin</option>
                                <option value="tuesday">Selasa</option>
                                <option value="wednesday">Rabu</option>
                                <option value="thursday">Kamis</option>
                                <option value="friday">Jumat</option>
                                <option value="saturday">Sabtu</option>
                            </select>
                        </div>
                        <div class="mb-4 grid grid-cols-2 gap-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Jam Mulai</label>
                                <input name="start_time" type="time" class="w-full rounded-md border px-3 py-2" required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Jam Selesai</label>
                                <input name="end_time" type="time" class="w-full rounded-md border px-3 py-2" required>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('modal-create-jadwal').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
            @foreach($records as $r)
                <div id="modal-edit-jadwal-{{ $r->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                    <div class="w-full max-w-md rounded-xl bg-white p-6">
                        <h3 class="mb-4 text-lg font-semibold">Edit Jadwal</h3>
                        <form action="{{ route('admin.academic.jadwal.update', $r->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
                                <select name="classroom_id" class="w-full rounded-md border px-3 py-2" required>
                                    @foreach($kelas ?? [] as $k)
                                        <option value="{{ $k->id }}" {{ $r->classroom_id == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Mapel</label>
                                <select name="subject_id" class="w-full rounded-md border px-3 py-2" required>
                                    @foreach($subjects ?? [] as $s)
                                        <option value="{{ $s->id }}" {{ $r->subject_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Hari</label>
                                <select name="day_of_week" class="w-full rounded-md border px-3 py-2" required>
                                    <option value="monday" {{ $r->day_of_week == 'monday' ? 'selected' : '' }}>Senin</option>
                                    <option value="tuesday" {{ $r->day_of_week == 'tuesday' ? 'selected' : '' }}>Selasa</option>
                                    <option value="wednesday" {{ $r->day_of_week == 'wednesday' ? 'selected' : '' }}>Rabu</option>
                                    <option value="thursday" {{ $r->day_of_week == 'thursday' ? 'selected' : '' }}>Kamis</option>
                                    <option value="friday" {{ $r->day_of_week == 'friday' ? 'selected' : '' }}>Jumat</option>
                                    <option value="saturday" {{ $r->day_of_week == 'saturday' ? 'selected' : '' }}>Sabtu</option>
                                </select>
                            </div>
                            <div class="mb-4 grid grid-cols-2 gap-2">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-slate-700">Jam Mulai</label>
                                    <input name="start_time" type="time" class="w-full rounded-md border px-3 py-2" value="{{ $r->start_time }}" required>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-slate-700">Jam Selesai</label>
                                    <input name="end_time" type="time" class="w-full rounded-md border px-3 py-2" value="{{ $r->end_time }}" required>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('modal-edit-jadwal-{{ $r->id }}').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Kalender modals --}}
        @if($section === 'kalender')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    window.addEventListener('open-create-kalender', function () {
                        const modal = document.getElementById('modal-create-kalender');
                        if (modal) modal.classList.remove('hidden');
                    });
                    window.addEventListener('open-edit-kalender', function (e) {
                        const id = e.detail?.id;
                        const modal = document.getElementById('modal-edit-kalender-' + id);
                        if (modal) modal.classList.remove('hidden');
                    });
                });
            </script>
            <div id="modal-create-kalender" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                <div class="w-full max-w-md rounded-xl bg-white p-6">
                    <h3 class="mb-4 text-lg font-semibold">Tambah Event Akademik</h3>
                    <form action="{{ route('admin.academic.kalender.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Judul</label>
                            <input name="title" type="text" class="w-full rounded-md border px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Tahun Ajaran</label>
                            <select name="tahun_ajaran_id" class="w-full rounded-md border px-3 py-2" required>
                                @foreach($tahunAjarans ?? [] as $ta)
                                    <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Semester</label>
                            <select name="semester_id" class="w-full rounded-md border px-3 py-2">
                                <option value="">- Pilih Semester -</option>
                                @foreach($semesters ?? [] as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Tanggal</label>
                            <input name="event_date" type="date" class="w-full rounded-md border px-3 py-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-slate-700">Keterangan</label>
                            <textarea name="description" class="w-full rounded-md border px-3 py-2" rows="2"></textarea>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('modal-create-kalender').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
            @foreach($records as $r)
                <div id="modal-edit-kalender-{{ $r->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
                    <div class="w-full max-w-md rounded-xl bg-white p-6">
                        <h3 class="mb-4 text-lg font-semibold">Edit Event Akademik</h3>
                        <form action="{{ route('admin.academic.kalender.update', $r->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Judul</label>
                                <input name="title" type="text" class="w-full rounded-md border px-3 py-2" value="{{ $r->title }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Tahun Ajaran</label>
                                <select name="tahun_ajaran_id" class="w-full rounded-md border px-3 py-2" required>
                                    @foreach($tahunAjarans ?? [] as $ta)
                                        <option value="{{ $ta->id }}" {{ $r->tahun_ajaran_id == $ta->id ? 'selected' : '' }}>{{ $ta->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Semester</label>
                                <select name="semester_id" class="w-full rounded-md border px-3 py-2">
                                    <option value="">- Pilih Semester -</option>
                                    @foreach($semesters ?? [] as $s)
                                        <option value="{{ $s->id }}" {{ $r->semester_id == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Tanggal</label>
                                <input name="event_date" type="date" class="w-full rounded-md border px-3 py-2" value="{{ $r->event_date ?? $r->start_date }}" required>
                            </div>
                            <div class="mb-4">
                                <label class="mb-1 block text-sm font-medium text-slate-700">Keterangan</label>
                                <textarea name="description" class="w-full rounded-md border px-3 py-2" rows="2">{{ $r->description }}</textarea>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('modal-edit-kalender-{{ $r->id }}').classList.add('hidden')" class="rounded-md border px-4 py-2">Batal</button>
                                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif

        <div class="rounded-3xl bg-white p-6 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Data {{ $title ?? 'Akademik' }}</h2>
                    <p class="text-sm text-slate-500">Tampilan data aktif pada struktur akademik ini.</p>
                </div>
                <span class="rounded-full bg-slate-100 px-4 py-2 text-sm text-slate-600">{{ $records->count() }} baris</span>
            </div>

            <form method="GET" class="mt-4 mb-6 flex flex-col gap-3 rounded-2xl bg-slate-50 p-4 md:flex-row md:items-center">
                <div class="flex-1">
                    <label for="search" class="sr-only">Cari data</label>
                    <input id="search" name="q" type="text" value="{{ request('q') }}" placeholder="Cari {{ strtolower($title) }}..." class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Cari</button>
                @if (request('q'))
                    <a href="{{ url()->current() }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-white">Reset</a>
                @endif
                @if($section === 'semester')
                    <div class="mb-4 flex items-center justify-end">
                        <button x-data @click="$dispatch('open-create-semester')" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Tambah Semester</button>
                    </div>
                @endif
            </form>

            <div class="mt-4 overflow-x-auto">
                @if($section === 'tahun-ajaran')
                    <div class="mb-4 flex items-center justify-end">
                        <button x-data @click="$dispatch('open-create-tahun')" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Tambah Tahun Ajaran</button>
                    </div>
                @endif
                @if($section === 'paket')
                    <div class="mb-4 flex items-center justify-end">
                        <button x-data @click="$dispatch('open-create-paket')" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Tambah Paket</button>
                    </div>
                @endif
                @if($section === 'kelas')
                    <div class="mb-4 flex items-center justify-end">
                        <button x-data @click="$dispatch('open-create-kelas')" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Tambah Kelas</button>
                    </div>
                @endif
                @if($section === 'mapel')
                    <div class="mb-4 flex items-center justify-end">
                        <button x-data @click="$dispatch('open-create-mapel')" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Tambah Mapel</button>
                    </div>
                @endif
                @if($section === 'jadwal')
                    <div class="mb-4 flex items-center justify-end">
                        <button x-data @click="$dispatch('open-create-jadwal')" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Tambah Jadwal</button>
                    </div>
                @endif
                @if($section === 'kalender')
                    <div class="mb-4 flex items-center justify-end">
                        <button x-data @click="$dispatch('open-create-kalender')" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Tambah Event</button>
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
                                        <div class="inline-flex items-center gap-2">
                                            <button x-data @click="$dispatch('open-edit-tahun', { id: {{ $record->id }} })" class="rounded-md bg-blue-500 px-3 py-1 text-sm text-white">Edit</button>
                                            <form action="{{ route('admin.academic.tahun-ajaran.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus tahun ajaran ini?')">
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
                                        <div class="inline-flex items-center gap-2">
                                            <button x-data @click="$dispatch('open-edit-semester', { id: {{ $record->id }} })" class="rounded-md bg-blue-500 px-3 py-1 text-sm text-white">Edit</button>
                                            <form action="{{ route('admin.academic.semester.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus semester ini?')">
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
                                        <div class="inline-flex items-center gap-2">
                                            <button x-data @click="$dispatch('open-edit-paket', { id: {{ $record->id }} })" class="rounded-md bg-blue-500 px-3 py-1 text-sm text-white">Edit</button>
                                            <form action="{{ route('admin.academic.paket.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus paket ini?')">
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
                                        <div class="inline-flex items-center gap-2">
                                            <button x-data @click="$dispatch('open-edit-kelas', { id: {{ $record->id }} })" class="rounded-md bg-blue-500 px-3 py-1 text-sm text-white">Edit</button>
                                            <form action="{{ route('admin.academic.kelas.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?')">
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
                                        <div class="inline-flex items-center gap-2">
                                            <button x-data @click="$dispatch('open-edit-mapel', { id: {{ $record->id }} })" class="rounded-md bg-blue-500 px-3 py-1 text-sm text-white">Edit</button>
                                            <form action="{{ route('admin.academic.mapel.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus mata pelajaran ini?')">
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
                                        <div class="inline-flex items-center gap-2">
                                            <button x-data @click="$dispatch('open-edit-jadwal', { id: {{ $record->id }} })" class="rounded-md bg-blue-500 px-3 py-1 text-sm text-white">Edit</button>
                                            <form action="{{ route('admin.academic.jadwal.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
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
                                        <div class="inline-flex items-center gap-2">
                                            <button x-data @click="$dispatch('open-edit-kalender', { id: {{ $record->id }} })" class="rounded-md bg-blue-500 px-3 py-1 text-sm text-white">Edit</button>
                                            <form action="{{ route('admin.academic.kalender.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus event akademik ini?')">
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
