@extends('layouts.master')

@section('title', $post->title)

@section('content')
<article class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold">{{ $post->title }}</h1>
    <p class="text-sm text-gray-600">{{ optional($post->published_at)->format('d M Y') }} • {{ $post->category?->name ?? '-' }}</p>
    @if($post->featured_image)
        <img src="{{ asset('storage/'.$post->featured_image) }}" alt="cover" class="w-full mt-4 rounded">
    @endif
    <div class="prose mt-4">{!! $post->content !!}</div>
</article>
@endsection
