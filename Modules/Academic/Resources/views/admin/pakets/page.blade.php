@extends('core::layouts.admin')

@section('content')
<x-page-header
    title="Paket"
    subtitle="Kelola paket dan kelas terkait"
    :primary-action="['label' => 'Buat Paket Baru', 'route' => 'admin.academic.paket.create']"
/
>

<x-card class="mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h6 class="mb-1">Daftar Paket</h6>
            <p class="small text-muted mb-0">Total {{ method_exists($pakets, 'total') ? $pakets->total() : $pakets->count() }} paket</p>
        </div>
    </div>

    <x-data-table :headers="['#', 'Nama Paket', 'Kode', 'Jumlah Kelas', 'Aksi']">
        @if($pakets->isNotEmpty())
            @foreach($pakets as $paket)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-semibold">{{ $paket->nama }}</div>
                        @if($paket->description)
                            <div class="small text-muted">{{ Str::limit($paket->description, 60) }}</div>
                        @endif
                    </td>
                    <td><code class="bg-light px-2 py-1 rounded small">{{ $paket->kode }}</code></td>
                    <td class="small text-muted">{{ $paket->kelas_count ?? 0 }} kelas</td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            @if(Route::has('admin.academic.paket.show'))
                                <a href="{{ route('admin.academic.paket.show', $paket) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                            @endif

                            @if(Route::has('admin.academic.paket.edit'))
                                <a href="{{ route('admin.academic.paket.edit', $paket) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @endif

                            @if(Route::has('admin.academic.paket.destroy'))
                                <form method="POST" action="{{ route('admin.academic.paket.destroy', $paket) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus paket ini?')">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="5" class="text-center py-4 text-muted">Belum ada paket.</td>
            </tr>
        @endif
    </x-data-table>

    @if(method_exists($pakets, 'links') && $pakets->hasPages())
        <div class="mt-3">
            {{ $pakets->links() }}
        </div>
    @endif
</x-card>

{{-- Page state for opening modals from controller-driven context --}}
<div id="pageState" style="display:none"
     data-open-modal="{{ $openModal ?? '' }}"
     data-edit-id="{{ isset($selectedPaket) ? $selectedPaket->id : '' }}"
     data-show-id="{{ isset($showPaket) ? $showPaket->id : '' }}">
</div>

@include('academic::admin.pakets.partials.modals')
@include('academic::admin.pakets.partials.detail-modal')

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const s = document.getElementById('pageState');
        if(!s) return;
        const open = s.dataset.openModal;
        try {
            if (open === 'create') {
                var el = document.getElementById('paketCreateModal');
                if(el) new bootstrap.Modal(el).show();
            } else if (open === 'edit') {
                var el = document.getElementById('paketEditModal');
                if(el) new bootstrap.Modal(el).show();
            }

            if (s.dataset.showId) {
                var el = document.getElementById('paketShowModal');
                if(el) new bootstrap.Modal(el).show();
            }
        } catch (e) {
            // fail silently; bootstrap may not be loaded in certain contexts
            console.error(e);
        }
    });
</script>
@endpush
@endsection
