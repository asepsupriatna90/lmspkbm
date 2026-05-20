@extends('cms::admin.layouts.dashboard')

@section('content')
<x-page-structure
    title="Galeri"
    subtitle="Kelola album galeri dan media publik website."
    contentClass="border-0 bg-transparent shadow-none"
>
    <x-slot name="headerActions">
        @if(Route::has('admin.cms.gallery.create'))
            <a href="{{ route('admin.cms.gallery.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah Galeri</a>
        @endif
    </x-slot>

    @include('cms::admin.galleries.partials.modals')

    @if($galleries->count())
    <div class="grid grid-cols-3 gap-6">
        @foreach($galleries as $gallery)
        <div class="rounded-lg border bg-white shadow-sm overflow-hidden">
            @if($gallery->cover_image)
                <img src="{{ asset('storage/' . $gallery->cover_image) }}" alt="{{ $gallery->title }}" class="h-40 w-full object-cover">
            @else
                <div class="h-40 w-full bg-slate-200 flex items-center justify-center">
                    <span class="text-slate-400">Tidak ada gambar</span>
                </div>
            @endif
            
            <div class="p-4 space-y-3">
                <h3 class="font-semibold text-slate-950 truncate">{{ $gallery->title }}</h3>
                <p class="text-sm text-slate-600 line-clamp-2">{{ $gallery->description }}</p>
                
                <div class="flex items-center justify-between">
                    <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $gallery->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800' }}">
                        {{ $gallery->status }}
                    </span>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.cms.gallery.edit', $gallery) }}" class="text-sky-600 hover:text-sky-700 text-sm">Edit</a>
                        <form action="{{ route('admin.cms.gallery.destroy', $gallery) }}" method="POST" class="inline" onsubmit="return confirm('Hapus galeri ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <x-slot name="actionButtons">
        {{ $galleries->links() }}
    </x-slot>
    @else
    <div class="rounded-lg border border-slate-200 bg-slate-50 p-6 text-center text-slate-600">
        <p>Belum ada galeri. @if(Route::has('admin.cms.gallery.create'))<a href="{{ route('admin.cms.gallery.create') }}" class="font-semibold text-sky-600 hover:underline">Buat galeri baru</a>@else<span class="font-semibold">Kontak admin untuk membuat galeri</span>@endif</p>
    </div>
    @endif
</x-page-structure>
@endsection
