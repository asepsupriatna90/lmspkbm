@extends('layouts.pengawas')

@section('content')
    <div class="py-8">
        <div class="max-w-4xl mx-auto">
            <x-page-header title="Dashboard Pengawas" subtitle="Ringkasan monitoring ujian" />

            <p class="text-gray-600">Halaman ini menampilkan ringkasan monitoring ujian untuk peran Pengawas. Fitur monitoring akan diimplementasikan pada Phase 5.</p>

            <div class="mt-6">
                <x-placeholder-page title="Monitoring Ujian" message="Fitur monitoring sedang dikembangkan." phase="Phase 5" />
            </div>
        </div>
    </div>
@endsection
