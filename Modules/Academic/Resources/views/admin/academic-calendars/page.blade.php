@extends('core::layouts.admin')

@section('content')
<x-page-header title="Daftar Kalender Akademik" :primary-action="['label' => 'Buat Kalender', 'route' => 'admin.academic-calendars.create']" />

@if($calendars->count())
    <x-card class="mb-4">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Tahun Ajaran</th>
                    <th>Semester</th>
                    <th>Judul</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Tipe</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($calendars as $calendar)
                    <tr>
                        <td>{{ $calendar->tahun_ajaran_id }}</td>
                        <td>{{ $calendar->semester_id }}</td>
                        <td>{{ $calendar->title }}</td>
                        <td>{{ $calendar->start_date }}</td>
                        <td>{{ $calendar->end_date }}</td>
                        <td>{{ $calendar->type }}</td>
                        <td>
                            <a href="{{ Route::has('admin.academic-calendars.show') ? route('admin.academic-calendars.show', $calendar) : '#' }}" class="text-primary">Lihat</a>
                            <a href="{{ Route::has('admin.academic-calendars.edit') ? route('admin.academic-calendars.edit', $calendar) : '#' }}" class="text-warning ml-2">Edit</a>
                            <form action="{{ Route::has('admin.academic-calendars.destroy') ? route('admin.academic-calendars.destroy', $calendar) : '#' }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-link text-danger p-0 ml-2" onclick="return confirm('Hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($calendars->hasPages())
            <div class="mt-3">{{ $calendars->links() }}</div>
        @endif
    </x-card>
@else
    <x-empty-state title="Belum ada kalender akademik" description="Silakan tambah kalender akademik." :primary-action="['label' => 'Buat Kalender', 'route' => 'admin.academic-calendars.create']" />
@endif

@include('academic::admin.academic-calendars.partials.modals')

<div id="calendar-spma-state" data-open-modal="{{ $openModal ?? '' }}" data-selected-id="{{ $selectedCalendar->id ?? '' }}" style="display:none;"></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var stateEl = document.getElementById('calendar-spma-state');
    if (!stateEl) return;
    var openModal = stateEl.dataset.openModal || '';

    if (openModal === 'create') {
        var modalEl = document.getElementById('calendarCreateModal');
        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
    if (openModal === 'edit') {
        var modalEl = document.getElementById('calendarEditModal');
        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
    if (openModal === 'show') {
        var modalEl = document.getElementById('calendarViewModal');
        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
});
</script>
@endpush
