@extends('cms::admin.layouts.dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-slate-950">Edit Galeri</h1>

    <form action="{{ route('admin.website.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-4 rounded-3xl border bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Judul</label>
            <input type="text" name="title" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('title', $gallery->title) }}" placeholder="Masukkan judul galeri">
            @error('title')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Masukkan deskripsi galeri">{{ old('description', $gallery->description) }}</textarea>
            @error('description')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-950 mb-2">Gambar Sampul</label>
            @if($gallery->cover_image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $gallery->cover_image) }}" alt="{{ $gallery->title }}" class="h-40 w-auto rounded">
                </div>
            @endif
            <input type="file" name="cover_image" accept="image/*" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('cover_image')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-950 mb-2">Tipe</label>
                <input type="text" name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" value="{{ old('type', $gallery->type) }}" placeholder="Foto, Video, Aktivitas, dll">
                @error('type')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-950 mb-2">Status</label>
                <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="draft" {{ old('status', $gallery->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $gallery->status) === 'published' ? 'selected' : '' }}>Dipublikasi</option>
                </select>
                @error('status')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">Simpan Perubahan</button>
            <a href="{{ route('admin.website.gallery.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-slate-50">Batal</a>
        </div>
    </form>
</div>
@endsection
