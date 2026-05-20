<x-data-table :headers="['#', 'Judul', 'Tipe', 'Status', 'Urutan', 'Aksi']">
    @foreach($banners as $banner)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                <div class="fw-semibold">{{ $banner->title }}</div>
                <div class="small text-muted">{{ $banner->link ?? 'Tanpa link' }}</div>
            </td>
            <td class="text-capitalize small text-muted">{{ $banner->type }}</td>
            <td>
                <span class="badge {{ $banner->status === 'active' ? 'bg-success' : 'bg-secondary' }} text-capitalize">
                    {{ $banner->status }}
                </span>
            </td>
            <td>{{ $banner->order }}</td>
            <td>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.cms.banners.edit', $banner) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

                    <form method="POST" action="{{ route('admin.cms.banners.destroy', $banner) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus banner ini?')">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    @endforeach
</x-data-table>
