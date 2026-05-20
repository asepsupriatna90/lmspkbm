@extends('layouts.master')

@section('title', $title ?? config('app.name', 'PKBM Smart Learning Platform'))

@section('navbar')@endsection
@section('sidebar')@endsection

@section('content')
    <div class="min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="w-100" style="max-width:720px">
            @yield('content')
        </div>
    </div>
@endsection

@push('scripts')
    @stack('scripts')
@endpush
