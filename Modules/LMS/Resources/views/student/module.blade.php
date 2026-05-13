@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-6 py-8">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ $module->title }}</h1>
                <p class="text-sm text-gray-600">{{ $module->description }}</p>
            </div>
            <div>
                @if($progress && $progress->status === 'completed')
                    <span class="px-3 py-1 rounded bg-green-100 text-green-800">Selesai</span>
                @else
                    <form action="{{ route('lms.student.module.complete', ['id' => $module->id]) }}" method="POST">
                        @csrf
                        <button class="px-3 py-1 rounded bg-blue-600 text-white">Tandai Selesai</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-6">
            <h3 class="font-semibold">Materi</h3>
            <ul class="mt-2 list-disc list-inside text-sm text-gray-700">
                @foreach($module->materials as $m)
                    <li>{{ $m->title }}</li>
                @endforeach
            </ul>
        </div>

        <div class="mt-6">
            <h3 class="font-semibold">Tugas</h3>
            <div class="mt-2 space-y-4">
                @foreach($module->assignments as $a)
                    <div class="rounded border p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $a->title }}</h4>
                                <p class="text-sm text-gray-600">{{ $a->description }}</p>
                            </div>
                            <span class="text-xs uppercase tracking-wide text-gray-500">{{ $a->status }}</span>
                        </div>

                        @if(isset($submissions[$a->id]))
                            <div class="mt-3 rounded bg-green-50 p-3 text-sm text-green-800">
                                Sudah dikumpulkan{{ $submissions[$a->id]->status === 'late' ? ' (terlambat)' : '' }}.
                            </div>
                        @endif

                        <form action="{{ route('siswa.lms.assignment.submit', ['id' => $a->id]) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jawaban</label>
                                <textarea name="answer_text" class="mt-1 block w-full rounded border px-3 py-2" rows="4">{{ old('answer_text') }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">File Lampiran</label>
                                <input type="file" name="submission_file" class="mt-1 block w-full rounded border px-3 py-2">
                            </div>
                            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Kirim Tugas</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
