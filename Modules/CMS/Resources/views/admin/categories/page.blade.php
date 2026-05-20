@extends('layouts.app')

@section('content')
<x-page-structure
    title="Kategori Artikel"
    subtitle="Kelola kategori untuk pengelompokan konten artikel."
    contentClass="border-0 bg-transparent shadow-none"
>
    <x-slot name="filters">
        <div class="flex items-center gap-3">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">Tambah Kategori</button>
            <p class="text-sm text-slate-500">Gunakan tombol untuk menambahkan kategori baru.</p>
        </div>
    </x-slot>

    @if(isset($openModal) && $openModal === 'edit' && isset($selectedCategory))
        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-2xl font-semibold mb-4">Edit Kategori</h2>
            <form action="{{ route('admin.cms.categories.update', $selectedCategory) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="text-sm font-semibold text-slate-700">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $selectedCategory->name) }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $selectedCategory->slug) }}" class="mt-1 w-full rounded-2xl border px-4 py-3" />
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">Deskripsi</label>
                    <textarea name="description" rows="4" class="mt-1 w-full rounded-2xl border px-4 py-3">{{ old('description', $selectedCategory->description) }}</textarea>
                </div>
                <div class="flex gap-3">
                    <button class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Perbarui</button>
                    <a href="{{ route('admin.cms.categories.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
                </div>
            </form>
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600">Nama</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600">Slug</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-4 py-3 text-sm text-slate-900">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $category->slug }}</td>
                        <td class="px-4 py-3 text-sm">
                            <a href="{{ route('admin.cms.categories.edit', $category) }}" class="text-sky-600">Edit</a>
                            <form action="{{ route('admin.cms.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="ml-3 text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-slot name="actionButtons">
        {{ $categories->links() }}
    </x-slot>
    @include('cms::admin.categories.partials.modals')
</x-page-structure>
@endsection
