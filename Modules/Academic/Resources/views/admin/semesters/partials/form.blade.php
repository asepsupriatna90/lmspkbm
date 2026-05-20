@php
    $mode = $mode ?? 'create';
    $semester = $semester ?? null;
    $action = $mode === 'edit'
        ? ((isset($semester) && Route::has('admin.academic.semester.update')) ? route('admin.academic.semester.update', $semester->id) : '#')
        : (Route::has('admin.academic.semester.store') ? route('admin.academic.semester.store') : '#');
@endphp

<form action="{{ $action }}" method="POST" class="mb-0">
    @csrf
    @if($mode === 'edit')
        @method('PUT')
    @endif

    @include('academic::admin.partials.form-errors')

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label class="form-label">Nama Semester</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $semester->nama ?? '') }}" required>
            <div class="form-text">Contoh: Semester 1, Semester Ganjil.</div>
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label">Tahun Ajaran</label>
            <select name="tahun_ajaran_id" class="form-select" required>
                <option value="">Pilih Tahun Ajaran</option>
                @foreach($tahunAjarans ?? [] as $ta)
                    <option value="{{ $ta->id }}" {{ (old('tahun_ajaran_id', $semester->tahun_ajaran_id ?? '') == $ta->id) ? 'selected' : '' }}>{{ $ta->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label">Urutan</label>
            <input type="number" name="order" class="form-control" min="1" value="{{ old('order', $semester->order ?? 1) }}">
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="draft" {{ old('status', $semester->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="active" {{ old('status', $semester->status ?? '') == 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="completed" {{ old('status', $semester->status ?? '') == 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="archived" {{ old('status', $semester->status ?? '') == 'archived' ? 'selected' : '' }}>Arsip</option>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $semester->description ?? '') }}</textarea>
        </div>
    </div>

    @include('academic::admin.partials.form-actions')
</form>
