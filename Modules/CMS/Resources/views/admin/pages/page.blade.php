@extends('cms::admin.layouts.dashboard')

@section('content')
<x-page-structure
    title="Halaman"
    subtitle="Kelola halaman statis website PKBM."
    contentClass="border-0 bg-transparent shadow-none"
>
    <x-slot name="headerActions">
        <button type="button" class="btn btn-primary d-inline-flex align-items-center rounded" data-bs-toggle="modal" data-bs-target="#pageModal">Tambah Halaman</button>
    </x-slot>

    @if($pages->count())
    <div class="overflow-hidden rounded border bg-white shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="bg-light border-bottom">
                    <tr>
                        <th class="px-3 py-2 text-start small fw-semibold text-dark">Judul</th>
                        <th class="px-3 py-2 text-start small fw-semibold text-dark">Slug</th>
                        <th class="px-3 py-2 text-start small fw-semibold text-dark">Status</th>
                        <th class="px-3 py-2 text-end small fw-semibold text-dark">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pages as $page)
                    <tr>
                        <td class="px-3 py-2 small text-dark">{{ $page->title }}</td>
                        <td class="px-3 py-2 small text-secondary">{{ $page->slug }}</td>
                        <td class="px-3 py-2 small">
                            @if($page->status === 'published')
                                <span class="badge bg-success text-white">{{ $page->status }}</span>
                            @else
                                <span class="badge bg-light text-secondary">{{ $page->status }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-end">
                            <a href="{{ route('admin.cms.pages.edit', $page) }}" class="link-primary">Edit</a>
                            <form action="{{ route('admin.cms.pages.destroy', $page) }}" method="POST" class="d-inline ms-3" onsubmit="return confirm('Hapus halaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link text-danger p-0">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <x-slot name="actionButtons">
        {{ $pages->links() }}
    </x-slot>
    @else
    <div class="rounded-lg border border-slate-200 bg-slate-50 p-6 text-center text-slate-600">
        <p>Belum ada halaman. <button type="button" class="font-semibold text-sky-600 hover:underline bg-transparent border-0 p-0" data-bs-toggle="modal" data-bs-target="#pageModal">Buat halaman baru</button></p>
    </div>
    @endif
    @include('cms::admin.pages.partials.modals')
</x-page-structure>
@endsection
