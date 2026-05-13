@extends('layouts.tutor')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Submission Tugas</h1>
            <p class="text-sm text-gray-600">{{ $assignment->title }} - {{ $assignment->module->title ?? '-' }}</p>
            <div class="mt-2 flex flex-wrap gap-2 text-xs">
                <span class="rounded-full bg-gray-100 px-3 py-1 text-gray-700">Total: {{ $submissions->count() }}</span>
                <span class="rounded-full bg-blue-100 px-3 py-1 text-blue-700">Submitted: {{ $submittedCount }}</span>
                <span class="rounded-full bg-green-100 px-3 py-1 text-green-700">Graded: {{ $gradedCount }}</span>
                <span class="rounded-full bg-yellow-100 px-3 py-1 text-yellow-700">Late: {{ $lateCount }}</span>
            </div>
        </div>
        <a href="{{ route('tutor.lms.assignments') }}" class="text-blue-600">Kembali</a>
    </div>

    <form method="GET" class="grid gap-3 rounded border bg-white p-4 md:grid-cols-3">
        <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 w-full rounded border px-3 py-2 text-sm">
                <option value="">Semua</option>
                <option value="submitted" @selected(($status ?? '') === 'submitted')>Submitted</option>
                <option value="graded" @selected(($status ?? '') === 'graded')>Graded</option>
                <option value="late" @selected(($status ?? '') === 'late')>Late</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Cari siswa</label>
            <input type="text" name="q" value="{{ $search ?? '' }}" class="mt-1 w-full rounded border px-3 py-2 text-sm" placeholder="Nama siswa">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm text-white">Filter</button>
            <a href="{{ route('tutor.lms.assignments.submissions', $assignment->id) }}" class="rounded border px-4 py-2 text-sm text-gray-700">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto rounded border bg-white">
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
                        <td class="px-4 py-3 text-sm text-gray-900">
                            <div class="font-medium">{{ $submission->siswa->name ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $submission->created_at?->format('d M Y H:i') }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $submission->status === 'graded' ? 'bg-green-100 text-green-700' : ($submission->status === 'late' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">{{ $submission->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $submission->score ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 space-y-2">
                            @if($submission->answer_text)
                                <div class="rounded bg-gray-50 p-3 text-sm text-gray-700">{{ \Illuminate\Support\Str::limit($submission->answer_text, 140) }}</div>
                            @endif
                            @if($submission->file_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::url($submission->file_path) }}" target="_blank" class="text-blue-600 text-sm">Lihat file</a>
                            @endif
                            @if($submission->feedback)
                                <div class="rounded bg-green-50 p-3 text-sm text-green-800">{{ $submission->feedback }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <form action="{{ route('tutor.lms.assignments.submissions.grade', $submission->id) }}" method="POST" class="space-y-2">
                                @csrf
                                <div>
                                    <input type="number" name="score" value="{{ old('score', $submission->score) }}" min="0" max="{{ $assignment->max_score }}" class="w-28 rounded border px-3 py-2 text-sm" placeholder="Nilai">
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
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada submission yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection