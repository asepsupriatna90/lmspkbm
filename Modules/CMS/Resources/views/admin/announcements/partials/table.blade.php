<x-data-table :headers="['#', 'Judul', 'Tipe', 'Prioritas', 'Status', 'Aksi']">
    @foreach($announcements as $announcement)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                <div class="fw-semibold">{{ $announcement->title }}</div>
                <div class="small text-muted">{{ Str::limit($announcement->content, 80) }}</div>
            </td>
            <td class="small text-muted text-capitalize">{{ $announcement->type }}</td>
            <td class="small text-muted text-capitalize">{{ $announcement->priority }}</td>
            <td>
                @if($announcement->status === 'published')
                    <span class="badge bg-success">Published</span>
                @elseif($announcement->status === 'draft')
                    <span class="badge bg-secondary">Draft</span>
                @elseif($announcement->status === 'archived')
                    <span class="badge bg-warning text-dark">Arsip</span>
                @else
                    <span class="badge bg-info text-dark">{{ ucfirst($announcement->status) }}</span>
                @endif
            </td>
            <td>
                <div class="d-flex flex-wrap gap-2">
                    @if(Route::has('admin.cms.announcements.edit'))
                        <a href="{{ route('admin.cms.announcements.edit', $announcement) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    @endif

                    @if($announcement->status !== 'published' && Route::has('admin.cms.announcements.publish'))
                        <form method="POST" action="{{ route('admin.cms.announcements.publish', $announcement) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Publikasikan pengumuman ini?')">Publikasikan</button>
                        </form>
                    @endif

                    @if(Route::has('admin.cms.announcements.destroy'))
                        <form method="POST" action="{{ route('admin.cms.announcements.destroy', $announcement) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pengumuman ini?')">Hapus</button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
    @endforeach
</x-data-table>
