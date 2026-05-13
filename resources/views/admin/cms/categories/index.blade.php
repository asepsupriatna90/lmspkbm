@extends('layouts.admin')

@section('title','Categories - CMS')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h2 class="text-xl font-semibold">Kategori Artikel</h2>
    <button onclick="document.getElementById('createForm').classList.toggle('hidden')" class="px-3 py-2 bg-green-600 text-white rounded">Tambah Kategori</button>
</div>

<div id="createForm" class="mb-4 hidden bg-white p-4 rounded shadow">
    <form action="{{ route('admin.cms.categories.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <input type="text" name="name" placeholder="Nama kategori" class="border rounded px-3 py-2">
            <input type="text" name="slug" placeholder="Slug (opsional)" class="border rounded px-3 py-2">
            <button class="px-3 py-2 bg-blue-600 text-white rounded">Simpan</button>
        </div>
    </form>
</div>

<div class="bg-white shadow rounded">
    <div class="p-4">
        <table class="min-w-full">
            <thead>
                <tr>
                    <th class="text-left">Nama</th>
                    <th class="text-left">Slug</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                <tr class="border-t">
                    <td class="py-2">{{ $cat->name }}</td>
                    <td class="py-2">{{ $cat->slug }}</td>
                    <td class="py-2 text-right">
                        <a href="{{ route('admin.cms.categories.edit', $cat) }}" class="text-indigo-600 mr-2">Edit</a>
                        <form action="{{ route('admin.cms.categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
