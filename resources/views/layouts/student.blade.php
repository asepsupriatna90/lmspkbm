@extends('layouts.master')

@section('sidebar')
    <x-sidebar.student />
@endsection

@section('navbar')
    <x-navbar.student />
@endsection

@section('breadcrumb')
    <x-breadcrumb />
@endsection

@section('flash')
    <x-flash />
@endsection

@section('loading')
    <x-loading />
@endsection
