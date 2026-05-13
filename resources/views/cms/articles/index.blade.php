@extends('layouts.master')

@php use Illuminate\Support\Str; @endphp

@section('title','Articles')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold">Artikel</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($posts as $post)
    <article class="bg-white p-4 rounded shadow">
        <h2 class="text-lg font-semibold"><a href="{{ route('articles.show', $post->slug) }}">{{ $post->title }}</a></h2>
        <p class="text-sm text-gray-600">{{ optional($post->published_at)->format('d M Y') }} • {{ $post->category?->name ?? '-' }}</p>
        <p class="mt-2 text-gray-700">{{ Str::limit(strip_tags($post->excerpt ?: $post->content), 160) }}</p>
    </article>
    @endforeach
</div>

<div class="mt-6">
    {{ $posts->links() }}
</div>
@endsection
