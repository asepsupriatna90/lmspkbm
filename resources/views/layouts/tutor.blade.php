@extends('layouts.master')

@section('sidebar')
    <x-sidebar.tutor />
@endsection

@section('navbar')
    <x-navbar.tutor />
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