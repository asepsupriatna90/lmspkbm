@extends('layouts.master')

@section('title', $title ?? config('app.name', 'PKBM Smart Learning Platform'))

@section('navbar')@endsection
@section('sidebar')@endsection

@section('content')
    <div class="d-flex align-items-center justify-content-center min-vh-100">
        <div class="w-100" style="max-width:420px">
            @yield('content')
        </div>
    </div>
@endsection
