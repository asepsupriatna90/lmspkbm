@extends('layouts.admin')

@section('title', '{{ $title }}')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header border-0">
                <h3 class="card-title">{{ $title }}</h3>
                <div class="card-tools">
                    <span class="badge badge-warning">Sedang Dikembangkan</span>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i>
                    Fitur ini sedang dalam tahap pengembangan dan akan tersedia pada Phase 2.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
