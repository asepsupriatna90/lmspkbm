@php
    $mode = $mode ?? 'create';
    $tahunAjaran = $tahunAjaran ?? null;
    $action = $mode === 'edit'
        ? ((isset($tahunAjaran) && Route::has('admin.academic.tahun-ajaran.update')) ? route('admin.academic.tahun-ajaran.update', $tahunAjaran->id) : '#')
        : (Route::has('admin.academic.tahun-ajaran.store') ? route('admin.academic.tahun-ajaran.store') : '#');
@endphp

<form action="{{ $action }}" method="POST" class="mb-0">
    @csrf
    @if($mode === 'edit')
        @method('PUT')
    @endif

    @include('academic::admin.partials.form-errors')

    <div class="mb-3">
        <label class="form-label">Nama (YYYY/YYYY)</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $tahunAjaran->nama ?? '') }}" required>
        <div class="form-text">Gunakan format tahun ajaran berurutan, contoh: 2025/2026.</div>
    </div>

    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $tahunAjaran->description ?? '') }}</textarea>
    </div>

    @if($mode === 'edit')
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="draft" {{ old('status', $tahunAjaran->status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="active" {{ old('status', $tahunAjaran->status ?? '') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="archived" {{ old('status', $tahunAjaran->status ?? '') === 'archived' ? 'selected' : '' }}>Arsip</option>
            </select>
        </div>
    @endif

    @include('academic::admin.partials.form-actions')
</form>
