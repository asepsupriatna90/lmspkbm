@extends('layouts.app')
@section('title', 'Semester')
@section('content')
<x-card header="Semester">
    <x-slot name="tools"><x-badge type="warning">Sedang Dikembangkan</x-badge></x-slot>
    <div class="card-body"><p class="text-muted"><i class="fas fa-info-circle"></i> Fitur ini akan tersedia pada Phase 2.</p></div>
</x-card>
@endsection
