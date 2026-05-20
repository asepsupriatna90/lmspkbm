@extends('layouts.app')

@section('content')
<x-page-structure
    title="Artikel"
    subtitle="Kelola konten artikel publik."
    contentClass="rounded-xl border border-gray-200 bg-white shadow-sm"
>
    <x-slot name="headerActions">
        <a href="{{ route('admin.cms.posts.create') }}" class="btn btn-primary d-inline-flex align-items-center rounded">Tambah Artikel</a>
    </x-slot>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-light">
                <tr>
                    <th class="px-3 py-2 text-start small fw-semibold text-secondary">Judul</th>
                    <th class="px-3 py-2 text-start small fw-semibold text-secondary">Kategori</th>
                    <th class="px-3 py-2 text-start small fw-semibold text-secondary">Status</th>
                    <th class="px-3 py-2 text-start small fw-semibold text-secondary">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($posts as $post)
                    <tr>
                        <td class="px-3 py-2 text-sm text-dark">{{ $post->title }}</td>
                        <td class="px-3 py-2 text-sm text-secondary">{{ $post->category->name ?? '-' }}</td>
                        <td class="px-3 py-2 text-sm text-secondary">{{ $post->status }}</td>
                        <td class="px-3 py-2 text-sm">
                            <a href="{{ route('admin.cms.posts.edit', $post) }}" class="text-sky-600">Edit</a>
                            <form action="{{ route('admin.cms.posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="ml-3 text-red-600">Hapus</button>
                            </form>
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><div class="fw-semibold">{{ $post->title }}</div></td>
                            <td class="small text-muted">{{ $post->category->name ?? '-' }}</td>
                            <td class="small text-muted">{{ $post->status }}</td>
                            <td class="px-3 py-2 small">
                            </td>
                        </tr>

    <x-slot name="actionButtons">
        {{ $posts->links() }}
    </x-slot>
</x-page-structure>
@endsection
