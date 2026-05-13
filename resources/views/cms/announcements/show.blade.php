@extends('layouts.master')

@section('title', $announcement->title)

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold">{{ $announcement->title }}</h1>
    <p class="text-sm text-gray-600">{{ optional($announcement->published_at)->format('d M Y') }} • {{ ucfirst($announcement->type) }}</p>
    <div class="mt-4 prose">{!! $announcement->content !!}</div>
</div>
@endsection
