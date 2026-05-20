@extends('cms::layouts.public')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="max-w-2xl">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Artikel</p>
        <h1 class="mt-4 text-4xl font-bold text-slate-950">Artikel Terbaru</h1>
        <p class="mt-4 text-slate-600">Informasi, berita, dan update pembelajaran dari PKBM Smart Learning Platform.</p>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse($posts as $post)
            <a href="{{ route('website.article.show', $post->slug) }}" class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                <div class="h-52 bg-slate-100">
                    @if($post->featured_image)
                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover" loading="lazy">
                    @endif
                </div>
                <div class="p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-600">{{ $post->category->name ?? 'Artikel' }}</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-950 group-hover:text-sky-600">{{ $post->title }}</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($post->excerpt, 130) }}</p>
                </div>
            </a>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 p-8 text-sm text-slate-500">Belum ada artikel publik.</div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $posts->links() }}
    </div>
</section>
@endsection
