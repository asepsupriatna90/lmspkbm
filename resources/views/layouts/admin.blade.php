@extends('layouts.master')

@section('sidebar')
    <x-sidebar.admin />
@endsection

@section('navbar')
    <x-navbar.admin />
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