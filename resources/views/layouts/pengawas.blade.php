@extends('layouts.master')

@section('sidebar')
    <x-sidebar.pengawas />
@endsection

@section('navbar')
    <x-navbar.pengawas />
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
