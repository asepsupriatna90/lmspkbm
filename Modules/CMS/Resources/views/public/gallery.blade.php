@extends('cms::layouts.public')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="max-w-2xl">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Galeri</p>
        <h1 class="mt-4 text-4xl font-bold text-slate-950">Galeri Kegiatan</h1>
        <p class="mt-4 text-slate-600">Dokumentasi aktivitas, prestasi, dan fasilitas PKBM Smart Learning Platform.</p>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse($galleries as $gallery)
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="h-52 bg-slate-100">
                    @if($gallery->cover_image)
                        <img src="{{ asset('storage/' . $gallery->cover_image) }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover" loading="lazy">
                    @endif
                </div>
                <div class="p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-600">{{ $gallery->type }}</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-950">{{ $gallery->title }}</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($gallery->description, 140) }}</p>
                </div>
            </div>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 p-8 text-sm text-slate-500">Belum ada galeri publik.</div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $galleries->links() }}
    </div>
</section>
@endsection
