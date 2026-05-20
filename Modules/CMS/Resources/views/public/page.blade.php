@extends('cms::layouts.public')

@section('content')
@php
    $content = $page->content ?? $fallback ?? '';
@endphp
<section class="container py-5">
    <div class="card shadow-sm rounded-4 border-0">
        <div class="card-body">
            <p class="small text-uppercase text-sky-700 fw-semibold">{{ $title ?? 'CMS Page' }}</p>
            <h1 class="mt-2 h2 fw-bold">{{ $heading ?? ($page->title ?? $title ?? 'Halaman') }}</h1>
            <div class="mt-4">
                @if($page)
                    {!! nl2br(e($content)) !!}
                @else
                    <p>{{ $content }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
