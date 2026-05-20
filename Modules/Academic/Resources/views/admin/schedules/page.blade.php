@extends('core::layouts.admin')

@section('content')
<x-page-header title="Daftar Jadwal" :primary-action="['label' => 'Buat Jadwal', 'route' => 'admin.schedules.create']" />

@if($schedules->count())
    <x-card class="mb-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h6 class="mb-1">Daftar Jadwal</h6>
                <p class="small text-muted mb-0">Total {{ $schedules->total() }} jadwal</p>
            </div>
        </div>

        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Nama</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schedules as $schedule)
                    <tr>
                        <td>{{ $schedule->day }}</td>
                        <td>{{ $schedule->name }}</td>
                        <td>{{ $schedule->start_time }}</td>
                        <td>{{ $schedule->end_time }}</td>
                        <td>{{ $schedule->description }}</td>
                        <td>
                            <a href="{{ route('admin.schedules.show', $schedule) }}" class="text-primary">Lihat</a>
                            <a href="{{ route('admin.schedules.edit', $schedule) }}" class="text-warning ml-2">Edit</a>
                            <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-link text-danger p-0 ml-2" onclick="return confirm('Hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($schedules->hasPages())
            <div class="mt-3">{{ $schedules->links() }}</div>
        @endif
    </x-card>
@else
    <x-empty-state title="Belum ada jadwal" description="Silakan tambah jadwal." :primary-action="['label' => 'Buat Jadwal', 'route' => 'admin.schedules.create']" />
@endif

@include('academic::admin.schedules.partials.modals')

<div id="schedule-spma-state" data-open-modal="{{ $openModal ?? '' }}" data-selected-id="{{ $selectedSchedule->id ?? '' }}" style="display:none;"></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var stateEl = document.getElementById('schedule-spma-state');
    if (!stateEl) return;
    var openModal = stateEl.dataset.openModal || '';

    if (openModal === 'create') {
        var modalEl = document.getElementById('scheduleCreateModal');
        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

    if (openModal === 'edit') {
        var modalEl = document.getElementById('scheduleEditModal');
        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

    if (openModal === 'show') {
        var modalEl = document.getElementById('scheduleViewModal');
        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
});
</script>
@endpush
