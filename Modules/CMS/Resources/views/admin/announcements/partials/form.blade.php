@php
    $mode = $mode ?? 'create';
    $announcement = $announcement ?? null;
    $action = $mode === 'edit'
        ? route('admin.cms.announcements.update', $announcement)
        : route('admin.cms.announcements.store');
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
        <input type="text" name="title" value="{{ old('title', $announcement->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Konten</label>
        <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $announcement->content ?? '') }}</textarea>
        @error('content')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <label class="form-label">Tipe</label>
            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                <option value="info" @selected(old('type', $announcement->type ?? '') === 'info')>Info</option>
                <option value="event" @selected(old('type', $announcement->type ?? '') === 'event')>Event</option>
                <option value="urgent" @selected(old('type', $announcement->type ?? '') === 'urgent')>Urgent</option>
                <option value="maintenance" @selected(old('type', $announcement->type ?? '') === 'maintenance')>Maintenance</option>
            </select>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Prioritas</label>
            <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                <option value="low" @selected(old('priority', $announcement->priority ?? '') === 'low')>Low</option>
                <option value="normal" @selected(old('priority', $announcement->priority ?? '') === 'normal')>Normal</option>
                <option value="high" @selected(old('priority', $announcement->priority ?? '') === 'high')>High</option>
            </select>
            @error('priority')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="draft" @selected(old('status', $announcement->status ?? '') === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $announcement->status ?? '') === 'published')>Published</option>
                <option value="archived" @selected(old('status', $announcement->status ?? '') === 'archived')>Arsip</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Terbit (opsional)</label>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($announcement?->published_at)->format('Y-m-d\TH:i') ?? '') }}" class="form-control @error('published_at') is-invalid @enderror">
        @error('published_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">{{ $mode === 'edit' ? 'Perbarui' : 'Simpan' }}</button>
    </div>
</form>
