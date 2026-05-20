@php
$editing = isset($selectedGallery) && $selectedGallery;
if ($editing) {
    $action = Route::has('admin.cms.gallery.update') ? route('admin.cms.gallery.update', $selectedGallery) : '#';
} else {
    $action = Route::has('admin.cms.gallery.store') ? route('admin.cms.gallery.store') : '#';
}
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-4 rounded-3xl border bg-white p-6 shadow-sm">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div>
        <label class="block text-sm font-semibold text-slate-950 mb-2">Judul</label>
        <input type="text" name="title" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('title', $selectedGallery->title ?? '') }}" placeholder="Masukkan judul galeri">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-950 mb-2">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Masukkan deskripsi galeri">{{ old('description', $selectedGallery->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-950 mb-2">Gambar Sampul</label>
        @if($editing && ($selectedGallery->cover_image ?? false))
            <div class="mb-3">
                <img src="{{ asset('storage/' . $selectedGallery->cover_image) }}" alt="{{ $selectedGallery->title ?? '' }}" class="h-40 w-auto rounded">
            </div>
        @endif
        <input type="file" name="cover_image" accept="image/*" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-950 mb-2">Gambar Galeri (Multiple)</label>
        @if($editing && ($selectedGallery->galleryImages->count() ?? 0) > 0)
            <div class="mb-3 grid grid-cols-4 gap-2">
                @foreach($selectedGallery->galleryImages as $image)
                    <img src="{{ asset('storage/' . $image->image) }}" alt="" class="h-20 w-full object-cover rounded">
                @endforeach
            </div>
        @endif
        <input type="file" name="images[]" multiple accept="image/*" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Tipe</label>
            <input type="text" name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('type', $selectedGallery->type ?? '') }}" placeholder="Foto, Video, Aktivitas, dll">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Status</label>
            <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="draft" {{ old('status', $selectedGallery->status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status', $selectedGallery->status ?? '') === 'published' ? 'selected' : '' }}>Dipublikasi</option>
            </select>
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">{{ $editing ? 'Simpan Perubahan' : 'Simpan Galeri' }}</button>
        <a href="{{ route('admin.cms.gallery.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-slate-50">Batal</a>
    </div>
</form>
