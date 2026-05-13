@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Kategori Artikel"
    subtitle="Kelola kategori untuk pengelompokan konten artikel."
    contentClass="border-0 bg-transparent shadow-none"
>
    <x-slot name="filters">
        <form action="{{ route('admin.website.categories.store') }}" method="POST" class="grid gap-4 md:grid-cols-3">
        @csrf
        <input type="text" name="name" placeholder="Nama kategori" class="rounded-2xl border px-4 py-3" />
        <input type="text" name="slug" placeholder="Slug opsional" class="rounded-2xl border px-4 py-3" />
        <button class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Simpan</button>
        <textarea name="description" rows="2" placeholder="Deskripsi" class="md:col-span-3 rounded-2xl border px-4 py-3"></textarea>
        </form>
    </x-slot>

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
                            <a href="{{ route('admin.website.categories.edit', $category) }}" class="text-sky-600">Edit</a>
                            <form action="{{ route('admin.website.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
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
</x-page-structure>
@endsection
