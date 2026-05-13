@extends('layouts.tutor')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-bold">Tugas Kelas</h1>
            <p class="text-sm text-gray-600">Daftar tugas yang bisa dipantau dan dinilai.</p>
        </div>
    </div>

    <div class="overflow-x-auto rounded border bg-white">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Judul</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Modul</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Submission</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($assignments as $assignment)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $assignment->title }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $assignment->module->title ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $assignment->submissions_count }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $assignment->status }}</td>
                        <td class="px-4 py-3 text-sm">
                            <a href="{{ route('tutor.lms.assignments.submissions', $assignment->id) }}" class="text-green-600">Submission</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada tugas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection