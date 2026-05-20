<x-data-table headers="['Kode','Nama','Deskripsi','Aksi']">
    @foreach($subjects as $subject)
        <tr>
            <td>{{ $subject->code }}</td>
            <td>{{ $subject->name }}</td>
            <td>{{ $subject->description }}</td>
            <td>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.subjects.show', $subject) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus mata pelajaran ini?')">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    @endforeach
</x-data-table>
