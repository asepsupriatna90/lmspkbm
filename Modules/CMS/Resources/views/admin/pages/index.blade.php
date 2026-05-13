@extends('cms::admin.layouts.dashboard')

@section('content')
<x-page-structure
    title="Halaman"
    subtitle="Kelola halaman statis website PKBM."
    contentClass="border-0 bg-transparent shadow-none"
>
    <x-slot name="headerActions">
        <a href="{{ route('admin.website.pages.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah Halaman</a>
    </x-slot>

    @if($pages->count())
    <div class="overflow-hidden rounded-lg border bg-white shadow-sm">
        <table class="w-full">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-slate-950">Judul</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-slate-950">Slug</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-slate-950">Status</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-slate-950">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($pages as $page)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 text-sm text-slate-950">{{ $page->title }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $page->slug }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $page->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800' }}">
                            {{ $page->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.website.pages.edit', $page) }}" class="text-sky-600 hover:text-sky-700">Edit</a>
                        <form action="{{ route('admin.website.pages.destroy', $page) }}" method="POST" class="inline" onsubmit="return confirm('Hapus halaman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-3 text-red-600 hover:text-red-700">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <x-slot name="actionButtons">
        {{ $pages->links() }}
    </x-slot>
    @else
    <div class="rounded-lg border border-slate-200 bg-slate-50 p-6 text-center text-slate-600">
        <p>Belum ada halaman. <a href="{{ route('admin.website.pages.create') }}" class="font-semibold text-sky-600 hover:underline">Buat halaman baru</a></p>
    </div>
    @endif
</x-page-structure>
@endsection
