@extends('cms::layouts.public')

@section('content')
@php
    $content = $page->content ?? $fallback ?? '';
@endphp
<section class="mx-auto max-w-5xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">{{ $title ?? 'CMS Page' }}</p>
        <h1 class="mt-4 text-4xl font-bold text-slate-950">{{ $heading ?? ($page->title ?? $title ?? 'Halaman') }}</h1>
        <div class="prose mt-8 max-w-none prose-slate">
            @if($page)
                {!! nl2br(e($content)) !!}
            @else
                <p>{{ $content }}</p>
            @endif
        </div>
    </div>
</section>
@endsection
