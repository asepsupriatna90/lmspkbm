@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-cyan-900 to-cyan-800 rounded-3xl p-8 text-white">
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <p class="text-sm text-green-700">✓ {{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-slate-900">Backup Database</h2>
            <form action="{{ route('settings.backup.create') }}" method="POST">
                @csrf
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">Buat Backup</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Filename</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Ukuran</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Tanggal</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($backups as $backup)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-sm text-slate-900">{{ $backup->filename }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $backup->formatted_size }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $backup->created_at->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4 text-sm flex gap-2">
                                <a href="{{ route('settings.backup.download', $backup) }}" class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">Download</a>
                                <form action="{{ route('settings.backup.destroy', $backup) }}" method="POST" onsubmit="return confirm('Hapus backup ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded-lg hover:bg-red-200">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-600">Belum ada backup</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection