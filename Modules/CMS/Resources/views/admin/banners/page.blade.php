@extends('cms::admin.layouts.dashboard')

@section('content')
<x-page-header
    title="Banner"
    subtitle="Kelola banner untuk hero dan slider website."
    :primary-action="['label' => 'Tambah Banner', 'route' => 'admin.cms.banners.create']"
/>

@if($banners->isEmpty())
    <x-empty-state
        title="Belum ada banner"
        description="Tambahkan banner baru untuk menampilkan materi promosi dan informasi penting di website." 
        :primary-action="['label' => 'Buat Banner', 'route' => 'admin.cms.banners.create']"
        icon="fas fa-images"
    />
@else
    <x-card class="mb-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-3">
            <div>
                <h6 class="mb-1">Daftar Banner</h6>
                <p class="small text-muted mb-0">Total {{ $banners->total() }} banner</p>
            </div>
        </div>

        @include('cms::admin.banners.partials.table')

        @if($banners->hasPages())
            <div class="mt-3">
                {{ $banners->links() }}
            </div>
        @endif
    </x-card>
@endif

@include('cms::admin.banners.partials.modals')

<div id="banner-spma-state" data-open-modal="{{ $openModal ?? '' }}" data-edit-id="{{ $selectedBanner->id ?? '' }}" style="display:none;"></div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var stateEl = document.getElementById('banner-spma-state');
        if (!stateEl) return;

        var openModal = stateEl.dataset.openModal || '';
        var editId = stateEl.dataset.editId || '';

        if (openModal === 'create') {
            var modalEl = document.getElementById('bannerCreateModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (openModal === 'edit' && editId) {
            var modalEl = document.getElementById('bannerEditModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    });
</script>
@endpush
