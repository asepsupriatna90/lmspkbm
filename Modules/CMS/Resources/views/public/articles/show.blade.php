@extends('cms::layouts.public')

@section('content')
<section class="mx-auto max-w-4xl px-4 py-20 sm:px-6 lg:px-8">
    <a href="{{ route('website.articles') }}" class="text-sm font-semibold text-sky-600">&larr; Kembali ke Artikel</a>
    <article class="mt-6 rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-600">{{ $post->category->name ?? 'Artikel' }}</p>
        <h1 class="mt-4 text-4xl font-bold text-slate-950">{{ $post->title }}</h1>
        <p class="mt-4 text-sm text-slate-500">{{ optional($post->published_at)->format('d M Y') }}</p>
        @if($post->featured_image)
            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="mt-8 h-72 w-full rounded-3xl object-cover" loading="lazy">
        @endif
        <div class="prose mt-8 max-w-none prose-slate">
            {!! nl2br(e($post->content)) !!}
        </div>
    </article>
</section>
@endsection
