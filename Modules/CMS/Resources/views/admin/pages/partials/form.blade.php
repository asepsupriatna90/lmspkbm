@php
$editing = isset($selectedPage) && $selectedPage;
$action = $editing ? route('admin.cms.pages.update', $selectedPage) : route('admin.cms.pages.store');
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div>
        <label class="text-sm font-semibold text-secondary">Judul</label>
        <input type="text" name="title" value="{{ old('title', $selectedPage->title ?? '') }}" class="form-control mt-1" required />
    </div>

    <div>
        <label class="text-sm font-semibold text-secondary">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $selectedPage->slug ?? '') }}" class="form-control mt-1" />
    </div>

    <div>
        <label class="text-sm font-semibold text-secondary">Konten</label>
        <textarea name="content" rows="10" class="form-control mt-1">{{ old('content', $selectedPage->content ?? '') }}</textarea>
    </div>

    <div>
        <label class="text-sm font-semibold text-secondary">Featured Image</label>
        <input type="file" name="featured_image" class="form-control mt-1" />
    </div>

    <div>
        <label class="text-sm font-semibold text-secondary">Status</label>
        <select name="status" class="form-select mt-1">
            <option value="draft" @selected(old('status', $selectedPage->status ?? '') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $selectedPage->status ?? '') === 'published')>Published</option>
        </select>
    </div>

    <div class="mt-4">
        <button class="btn btn-primary">{{ $editing ? 'Perbarui' : 'Simpan' }}</button>
        <a href="{{ route('admin.cms.pages.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
