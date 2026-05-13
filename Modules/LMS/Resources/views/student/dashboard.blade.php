@extends($layout ?? 'layouts.student')

@section('content')
    @php
        $modules = $modules ?? collect();
        $academic = $academic ?? [];
        $panelPrefix = $layout === 'layouts.tutor'
            ? 'tutor.lms'
            : ($layout === 'layouts.admin' ? 'admin.pembelajaran' : 'lms.student');
        $continueRoute = $modules->first() && $panelPrefix === 'lms.student'
            ? route('lms.student.module.show', ['id' => $modules->first()->id])
            : route($panelPrefix . '.modules');
    @endphp

    <div class="space-y-6">
        <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-blue-900 to-slate-800 p-8 text-white shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-blue-200">LMS Core</p>
                    <h1 class="mt-2 text-3xl font-semibold">Dashboard Pembelajaran</h1>
                    <p class="mt-2 text-sm text-slate-200">Akses modul, materi, tugas, quiz, progress, nilai, dan sertifikat dari satu pusat belajar.</p>
                </div>
                <a href="{{ $continueRoute }}" class="inline-flex items-center rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-900">Continue Learning</a>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <a href="{{ route($panelPrefix . '.modules') }}" class="rounded-3xl bg-white p-6 shadow-sm transition hover:shadow-md">
                <p class="text-sm text-slate-500">My Modules</p>
                <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $modules->count() }}</p>
            </a>
            <a href="{{ route($panelPrefix . '.assignments') }}" class="rounded-3xl bg-white p-6 shadow-sm transition hover:shadow-md">
                <p class="text-sm text-slate-500">Assignments Due</p>
                <p class="mt-3 text-2xl font-semibold text-slate-900">Sedang Dikembangkan</p>
            </a>
            <a href="{{ route($panelPrefix . '.quizzes') }}" class="rounded-3xl bg-white p-6 shadow-sm transition hover:shadow-md">
                <p class="text-sm text-slate-500">Quiz Today</p>
                <p class="mt-3 text-2xl font-semibold text-slate-900">Sedang Dikembangkan</p>
            </a>
            <a href="{{ route($panelPrefix . '.progress') }}" class="rounded-3xl bg-white p-6 shadow-sm transition hover:shadow-md">
                <p class="text-sm text-slate-500">Progress</p>
                <p class="mt-3 text-2xl font-semibold text-slate-900">Sedang Dikembangkan</p>
            </a>
        </div>

        @if(!empty($academic['enrollment']))
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Current Class</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $academic['enrollment']->class_name ?? '-' }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $academic['enrollment']->package_name ?? '-' }} / {{ $academic['enrollment']->semester_name ?? '-' }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Enrolled Subjects</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $academic['subjects']->count() }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Today Schedule</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $academic['todaySchedule']->count() }}</p>
                </div>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-3xl bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">My Modules</h2>
                        <p class="text-sm text-slate-500">Modul aktif yang terhubung ke kelas dan enrollment Anda.</p>
                    </div>
                    <a href="{{ route($panelPrefix . '.modules') }}" class="text-sm font-semibold text-blue-600">Lihat semua</a>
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
                            <div class="mt-4">
                                <div class="h-2 rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full bg-blue-600" style="width: 35%"></div>
                                </div>
                                <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                                    <span>{{ optional($module->kelas)->nama ?? '-' }}</span>
                                    <a href="{{ $panelPrefix === 'lms.student' ? route('lms.student.module.show', ['id' => $module->id]) : route($panelPrefix . '.modules') }}" class="font-semibold text-blue-600">Buka</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500 md:col-span-2 xl:col-span-3">
                            Belum ada modul aktif untuk enrollment Anda.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Learning Timeline</h2>
                <div class="mt-4 space-y-4 text-sm">
                    <div class="rounded-2xl bg-slate-50 p-4">Modul</div>
                    <div class="rounded-2xl bg-slate-50 p-4">Materi</div>
                    <div class="rounded-2xl bg-slate-50 p-4">Tugas</div>
                    <div class="rounded-2xl bg-slate-50 p-4">Quiz</div>
                    <div class="rounded-2xl bg-slate-50 p-4">Progress</div>
                    <div class="rounded-2xl bg-slate-50 p-4">Nilai</div>
                    <div class="rounded-2xl bg-slate-50 p-4">Sertifikat</div>
                </div>
            </div>
        </div>

        @if(!empty($academic['subjects']) || !empty($academic['todaySchedule']))
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Enrolled Subjects</h2>
                    <div class="mt-4 space-y-3">
                        @forelse($academic['subjects'] ?? [] as $subject)
                            <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                                <span class="font-medium text-slate-700">{{ $subject->name }}</span>
                                <span class="text-xs text-slate-500">{{ $subject->weekly_hours }} JP</span>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">Belum ada mapel aktif.</div>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Schedule Today</h2>
                    <div class="mt-4 space-y-3">
                        @forelse($academic['todaySchedule'] ?? [] as $schedule)
                            <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-slate-700">{{ $schedule->subject_name }}</span>
                                    <span class="text-xs text-slate-500">{{ $schedule->start_time }} - {{ $schedule->end_time }}</span>
                                </div>
                                <p class="mt-1 text-sm text-slate-500">{{ strtoupper($schedule->mode ?? 'offline') }}</p>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500">Tidak ada jadwal hari ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
