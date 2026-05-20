@extends('core::layouts.admin')

@section('content')
<x-page-header
    title="Pengumuman"
    subtitle="Kelola pengumuman publik sekolah."
    :primary-action="['label' => 'Tambah Pengumuman', 'route' => 'admin.cms.announcements.create']"
/>

@if($announcements->isEmpty())
    <x-empty-state
        title="Belum ada pengumuman"
        description="Tambahkan pengumuman untuk menjangkau siswa, tutor, dan wali pembelajaran."
        icon="fas fa-bullhorn"
        :primary-action="['label' => 'Buat Pengumuman', 'route' => 'admin.cms.announcements.create']"
    />
@else
    <x-card class="mb-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-3">
            <div>
                <h6 class="mb-1">Daftar Pengumuman</h6>
                <p class="small text-muted mb-0">Total {{ $announcements->total() }} pengumuman</p>
            </div>
        </div>

        @include('cms::admin.announcements.partials.table')

        @if($announcements->hasPages())
            <div class="mt-3">
                {{ $announcements->links() }}
            </div>
        @endif
    </x-card>
@endif

@include('cms::admin.announcements.partials.modals')

<div id="announcement-spma-state"
     data-open-modal="{{ $openModal ?? '' }}"
     data-edit-id="{{ $selectedAnnouncement->id ?? '' }}"
     style="display:none;"
></div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var stateEl = document.getElementById('announcement-spma-state');
        if (!stateEl) return;

        var openModal = stateEl.dataset.openModal || '';
        var editId = stateEl.dataset.editId || '';

        if (openModal === 'create') {
            var modalEl = document.getElementById('announcementCreateModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }

        if (openModal === 'edit' && editId) {
            var modalEl = document.getElementById('announcementEditModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    });
</script>
@endpush
