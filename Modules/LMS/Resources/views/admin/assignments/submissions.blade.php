@extends('layouts.admin')

@section('content')
<x-page-structure
    title="Submission Tugas"
    subtitle="{{ $assignment->title }} - {{ $assignment->module->title ?? '-' }}"
    contentClass="rounded-xl border border-gray-200 bg-white shadow-sm"
>
    <x-slot name="headerActions">
        <a href="{{ route('admin.pembelajaran.assignments.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Kembali</a>
    </x-slot>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Siswa</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Nilai</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Jawaban</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($submissions as $submission)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $submission->siswa->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $submission->status }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $submission->score ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            <div>{{ $submission->answer_text ? \Illuminate\Support\Str::limit($submission->answer_text, 80) : '-' }}</div>
                            @if($submission->file_path)
                                <div class="mt-1 text-xs text-blue-600">{{ $submission->file_path }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <form action="{{ route('admin.pembelajaran.assignments.submissions.grade', $submission->id) }}" method="POST" class="space-y-2">
                                @csrf
                                <div>
                                    <input type="number" name="score" value="{{ old('score', $submission->score) }}" min="0" max="{{ $assignment->max_score }}" class="w-24 rounded border px-3 py-2 text-sm" placeholder="Nilai">
                                </div>
                                <div>
                                    <textarea name="feedback" rows="2" class="w-full rounded border px-3 py-2 text-sm" placeholder="Feedback">{{ old('feedback', $submission->feedback) }}</textarea>
                                </div>
                                <button type="submit" class="rounded bg-blue-600 px-3 py-2 text-white text-sm">Simpan Nilai</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada submission.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-page-structure>
@endsection