@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Materi"
    subtitle="Kelola konten materi pembelajaran untuk setiap modul."
    contentClass="rounded-xl border border-gray-200 bg-white shadow-sm"
>
    <x-slot name="headerActions">
        <a href="{{ route('admin.pembelajaran.materials.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah Materi</a>
    </x-slot>

    <div class="overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr>
                <th class="p-3">ID</th>
                <th class="p-3">Judul</th>
                <th class="p-3">Modul</th>
                <th class="p-3">Tipe</th>
                <th class="p-3">Urutan</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materials as $m)
                <tr>
                    <td class="p-3">{{ $m->id }}</td>
                    <td class="p-3">{{ $m->title }}</td>
                    <td class="p-3">{{ $m->module->title ?? '-' }}</td>
                    <td class="p-3">{{ $m->type }}</td>
                    <td class="p-3">{{ $m->order }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.pembelajaran.materials.edit', $m->id) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('admin.pembelajaran.materials.destroy', $m->id) }}" method="POST" style="display:inline">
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
