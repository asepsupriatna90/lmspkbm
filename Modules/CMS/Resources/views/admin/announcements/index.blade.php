@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Pengumuman"
    subtitle="Kelola pengumuman publik sekolah."
    contentClass="rounded-xl border border-gray-200 bg-white shadow-sm"
>
    <x-slot name="headerActions">
        <a href="{{ route('admin.website.announcements.create') }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah Pengumuman</a>
    </x-slot>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600">Judul</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600">Tipe</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600">Prioritas</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($announcements as $announcement)
                    <tr>
                        <td class="px-4 py-3 text-sm text-slate-900">{{ $announcement->title }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $announcement->type }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $announcement->priority }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $announcement->status }}</td>
                        <td class="px-4 py-3 text-sm">
                            <a href="{{ route('admin.website.announcements.edit', $announcement) }}" class="text-teal-600">Edit</a>
                            <form action="{{ route('admin.website.announcements.destroy', $announcement) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="ml-3 text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada pengumuman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-slot name="actionButtons">
        {{ $announcements->links() }}
    </x-slot>
</x-page-structure>
@endsection
