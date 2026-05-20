@php
    $mode = $mode ?? 'create';
    $banner = $banner ?? null;
    $action = $mode === 'edit'
        ? route('admin.cms.banners.update', $banner)
        : route('admin.cms.banners.store');
@endphp

<form action="{{ $action }}" method="POST" class="mb-0">
    @csrf
    @if($mode === 'edit')
        @method('PUT')
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="title" value="{{ old('title', $banner->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">URL Gambar</label>
        <input type="url" name="image_url" value="{{ old('image_url', $banner->image_url ?? '') }}" class="form-control @error('image_url') is-invalid @enderror" placeholder="https://example.com/image.jpg">
        @error('image_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">URL Link (opsional)</label>
        <input type="url" name="link" value="{{ old('link', $banner->link ?? '') }}" class="form-control @error('link') is-invalid @enderror" placeholder="https://example.com">
        @error('link')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <label class="form-label">Tipe</label>
            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                <option value="hero" @selected(old('type', $banner->type ?? '') === 'hero')>Hero</option>
                <option value="slider" @selected(old('type', $banner->type ?? '') === 'slider')>Slider</option>
            </select>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Urutan</label>
            <input type="number" name="order" value="{{ old('order', $banner->order ?? 0) }}" min="0" class="form-control @error('order') is-invalid @enderror" required>
            @error('order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="active" @selected(old('status', $banner->status ?? '') === 'active')>Aktif</option>
                <option value="inactive" @selected(old('status', $banner->status ?? '') === 'inactive')>Nonaktif</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">{{ $mode === 'edit' ? 'Perbarui' : 'Simpan' }}</button>
    </div>
</form>
