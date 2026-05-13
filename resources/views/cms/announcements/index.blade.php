@extends('layouts.master')

@php use Illuminate\Support\Str; @endphp

@section('title','Pengumuman')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold">Pengumuman</h1>
</div>

<div class="space-y-4">
    @foreach($announcements as $ann)
    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-lg font-semibold"><a href="{{ route('announcements.show', $ann->id) }}">{{ $ann->title }}</a></h2>
        <p class="text-sm text-gray-600">{{ optional($ann->published_at)->format('d M Y') }} • {{ ucfirst($ann->type) }}</p>
        <p class="mt-2 text-gray-700">{{ Str::limit(strip_tags($ann->content), 220) }}</p>
    </div>
    @endforeach
</div>

<div class="mt-6">{{ $announcements->links() }}</div>
@endsection
