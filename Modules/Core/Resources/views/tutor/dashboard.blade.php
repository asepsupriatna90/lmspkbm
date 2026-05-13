@extends('layouts.tutor')

@section('title', 'Tutor Dashboard')

@section('content')
    @php
        $modules = $modules ?? collect();
        $stats = $tutorStats ?? ['modules' => 0, 'grading' => 0, 'progress' => 0];
        $academic = $academic ?? [];
    @endphp

    <div class="space-y-6">
        <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-blue-900 to-slate-800 p-8 text-white shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-blue-200">LMS Tutor Hub</p>
                    <h1 class="mt-2 text-3xl font-semibold">Dashboard Tutor</h1>
                    <p class="mt-2 text-sm text-slate-200">Kelola modul, tugas, quiz, dan progress belajar dari satu pusat kerja.</p>
                </div>
                <a href="{{ route('tutor.lms.modules') }}" class="inline-flex items-center rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-900">Manage LMS</a>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Created Modules</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['modules'] }}</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Grading Tasks</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['grading'] }}</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Progress Records</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['progress'] }}</p>
            </div>
        </div>

        @if(!empty($academic['assignedClasses']) || !empty($academic['assignedSubjects']))
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Assigned Classes</h2>
                    <div class="mt-4 space-y-3">
                        @forelse($academic['assignedClasses'] ?? [] as $classroom)
                            <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-slate-700">{{ $classroom->nama }}</span>
                                    <span class="text-xs text-slate-500">{{ optional($classroom->paket)->nama ?? '-' }}</span>
                                </div>
                                <p class="mt-1 text-sm text-slate-500">{{ optional($classroom->semester)->nama ?? '-' }}</p>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">Belum ada kelas yang ditugaskan.</div>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Assigned Subjects</h2>
                    <div class="mt-4 space-y-3">
                        @forelse($academic['assignedSubjects'] ?? [] as $subject)
                            <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-slate-700">{{ $subject->subject_name }}</span>
                                    <span class="text-xs text-slate-500">{{ $subject->weekly_hours }} JP</span>
                                </div>
                                <p class="mt-1 text-sm text-slate-500">{{ $subject->class_name }}</p>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">Belum ada mapel yang ditugaskan.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-3xl bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">Recent Modules</h2>
                        <p class="text-sm text-slate-500">Modul yang baru Anda buat atau ubah.</p>
                    </div>
                    <a href="{{ route('tutor.lms.modules') }}" class="text-sm font-semibold text-blue-600">Lihat semua</a>
                </div>

                <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @forelse($modules as $module)
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-semibold text-slate-900">{{ $module->title }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($module->description, 90) }}</p>
                                </div>
                                <span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700">{{ strtoupper($module->status) }}</span>
                            </div>
                            <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                                <span>{{ optional($module->kelas)->nama ?? '-' }}</span>
                                <a href="{{ route('tutor.lms.modules') }}" class="font-semibold text-blue-600">Manage</a>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500 md:col-span-2 xl:col-span-3">
                            Belum ada modul yang dibuat.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Tutor Actions</h2>
                <div class="mt-4 space-y-3">
                    <a href="{{ route('tutor.lms.assignments') }}" class="block rounded-2xl bg-slate-50 p-4 text-sm font-medium text-slate-700">Review assignments</a>
                    <a href="{{ route('tutor.lms.quizzes') }}" class="block rounded-2xl bg-slate-50 p-4 text-sm font-medium text-slate-700">Manage quizzes</a>
                    <a href="{{ route('tutor.lms.progress') }}" class="block rounded-2xl bg-slate-50 p-4 text-sm font-medium text-slate-700">Monitor progress</a>
                    <a href="{{ route('tutor.lms.grades') }}" class="block rounded-2xl bg-slate-50 p-4 text-sm font-medium text-slate-700">View grades</a>
                </div>
            </div>
        </div>

        @if(!empty($academic['scheduleToday']))
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Teaching Schedule Today</h2>
                <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                    @forelse($academic['scheduleToday'] as $schedule)
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="font-semibold text-slate-700">{{ $schedule->subject_name }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $schedule->class_name }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $schedule->start_time }} - {{ $schedule->end_time }}</p>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500 md:col-span-2 xl:col-span-3">Tidak ada jadwal mengajar hari ini.</div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
@endsection