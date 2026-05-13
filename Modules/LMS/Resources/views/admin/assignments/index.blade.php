@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Tugas"
    subtitle="Kelola tugas, submission, dan alur penilaian."
    contentClass="rounded-xl border border-gray-200 bg-white shadow-sm"
>
    <x-slot name="headerActions">
        <a href="{{ route('admin.pembelajaran.assignments.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah Tugas</a>
    </x-slot>

    <div class="overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr>
                <th class="p-3">ID</th>
                <th class="p-3">Judul</th>
                <th class="p-3">Modul</th>
                <th class="p-3">Status</th>
                <th class="p-3">Urutan</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assignments as $a)
                <tr>
                    <td class="p-3">{{ $a->id }}</td>
                    <td class="p-3">{{ $a->title }}</td>
                    <td class="p-3">{{ $a->module->title ?? '-' }}</td>
                    <td class="p-3">{{ $a->status }}</td>
                    <td class="p-3">{{ $a->order ?? '-' }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.pembelajaran.assignments.submissions', $a->id) }}" class="text-green-600 mr-3">Submission</a>
                        <a href="{{ route('admin.pembelajaran.assignments.edit', $a->id) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('admin.pembelajaran.assignments.destroy', $a->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 ml-2" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</x-page-structure>
@endsection
