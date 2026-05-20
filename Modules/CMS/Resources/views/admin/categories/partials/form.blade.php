@php
$editing = isset($selectedCategory) && $selectedCategory;
$action = $editing ? route('admin.cms.categories.update', $selectedCategory) : route('admin.cms.categories.store');
$method = $editing ? 'PUT' : 'POST';
@endphp

<form action="{{ $action }}" method="POST" class="space-y-4">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div>
        <label class="text-sm font-semibold text-slate-700">Nama</label>
        <input type="text" name="name" value="{{ old('name', $selectedCategory->name ?? '') }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
    </div>
    <div>
        <label class="text-sm font-semibold text-slate-700">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $selectedCategory->slug ?? '') }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
    </div>
    <div>
        <label class="text-sm font-semibold text-slate-700">Deskripsi</label>
        <textarea name="description" rows="4" class="mt-1 w-full rounded-2xl border px-4 py-3">{{ old('description', $selectedCategory->description ?? '') }}</textarea>
    </div>

    <div class="flex gap-3">
        <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">{{ $editing ? 'Perbarui' : 'Simpan' }}</button>
        <a href="{{ route('admin.cms.categories.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
    </div>
</form>
