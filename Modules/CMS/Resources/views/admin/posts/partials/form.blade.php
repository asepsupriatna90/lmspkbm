@php
$editing = isset($selectedPost) && $selectedPost;
$action = $editing ? route('admin.cms.posts.update', $selectedPost) : route('admin.cms.posts.store');
$method = $editing ? 'PUT' : 'POST';
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="mb-3">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div>
        <label class="text-sm font-semibold text-secondary">Judul</label>
        <input type="text" name="title" value="{{ old('title', $selectedPost->title ?? '') }}" class="form-control mt-1" />
    </div>
    <div>
        <label class="text-sm font-semibold text-secondary">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $selectedPost->slug ?? '') }}" class="form-control mt-1" />
    </div>
    <div>
        <label class="text-sm font-semibold text-secondary">Kategori</label>
        <select name="post_category_id" class="form-select mt-1">
            <option value="">-- Pilih --</option>
            @foreach($categories ?? [] as $category)
                <option value="{{ $category->id }}" @selected((int)old('post_category_id', $selectedPost->post_category_id ?? '') === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-semibold text-secondary">Ringkasan</label>
        <textarea name="excerpt" rows="3" class="form-control mt-1">{{ old('excerpt', $selectedPost->excerpt ?? '') }}</textarea>
    </div>
    <div>
        <label class="text-sm font-semibold text-secondary">Konten</label>
        <textarea name="content" rows="10" class="form-control mt-1">{{ old('content', $selectedPost->content ?? '') }}</textarea>
    </div>
    <div>
        <label class="text-sm font-semibold text-secondary">Featured Image</label>
        <input type="file" name="featured_image" class="form-control mt-1" />
    </div>
    <div>
        <label class="text-sm font-semibold text-secondary">Status</label>
        <select name="status" class="form-select mt-1">
            <option value="draft" @selected(old('status', $selectedPost->status ?? '') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $selectedPost->status ?? '') === 'published')>Published</option>
            <option value="archived" @selected(old('status', $selectedPost->status ?? '') === 'archived')>Archived</option>
        </select>
    </div>

    <div class="mt-4 flex gap-2">
        <button class="btn btn-primary d-inline-flex align-items-center rounded">{{ $editing ? 'Perbarui' : 'Simpan' }}</button>
        <a href="{{ route('admin.cms.posts.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center rounded">Batal</a>
    </div>
</form>
