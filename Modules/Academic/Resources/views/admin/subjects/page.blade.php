@extends('core::layouts.admin')

@section('content')
<x-page-header
    title="Daftar Mata Pelajaran"
    subtitle="Kelola mata pelajaran yang tersedia untuk paket, kelas, dan jadwal."
    :primary-action="['label' => 'Buat Mata Pelajaran', 'route' => 'admin.subjects.create']"
/>

@if($subjects->isEmpty())
    @include('academic::admin.subjects.partials.empty-state')
@else
    <x-card class="mb-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-3">
            <div>
                <h6 class="mb-1">Daftar Mata Pelajaran</h6>
                <p class="small text-muted mb-0">Total {{ $subjects->total() }} mata pelajaran</p>
            </div>
        </div>

        @include('academic::admin.subjects.partials.table')

        @if($subjects->hasPages())
            <div class="mt-3">
                {{ $subjects->links() }}
            </div>
        @endif
    </x-card>
@endif

@include('academic::admin.subjects.partials.modals')

<div id="subject-spma-state" data-open-modal="{{ $openModal ?? '' }}" data-subject-id="{{ $selectedSubject->id ?? '' }}" style="display:none;"></div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var stateEl = document.getElementById('subject-spma-state');
        if (!stateEl) return;

        var openModal = stateEl.dataset.openModal || '';

        if (openModal === 'create') {
            var modalEl = document.getElementById('subjectCreateModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (openModal === 'edit') {
            var modalEl = document.getElementById('subjectEditModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (openModal === 'show') {
            var modalEl = document.getElementById('subjectViewModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    });
</script>
@endpush
