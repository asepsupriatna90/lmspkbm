@extends('layouts.student')

@section('title', 'Student Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-gradient-to-r from-blue-500 to-purple-600 p-8 text-white shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-semibold">Welcome back, {{ auth()->user()->name }}!</h1>
                    <p class="mt-2 text-sm text-blue-100">Track your learning progress and access course materials.</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-white bg-opacity-20 px-4 py-2 text-sm font-semibold text-white">
                    Sedang Dikembangkan
                </span>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-4 lg:grid-cols-2">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Progress</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">Sedang Dikembangkan</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Modules Done</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">Sedang Dikembangkan</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Upcoming Exams</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">Sedang Dikembangkan</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Certificates</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">Sedang Dikembangkan</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Current Learning</h2>
                <p class="mt-2 text-sm text-slate-500">Access your course materials and continue your learning journey.</p>
                <div class="mt-5 rounded-3xl bg-blue-50 p-5 text-sm font-medium text-blue-800">Sedang Dikembangkan</div>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Learning Progress</h2>
                <p class="mt-2 text-sm text-slate-500">Monitor your progress and achievements in the foundation phase.</p>
                <div class="mt-5 rounded-3xl bg-emerald-50 p-5 text-sm font-medium text-emerald-800">Sedang Dikembangkan</div>
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900">Announcements</h2>
            <p class="mt-2 text-sm text-slate-500">Important system announcements and status updates appear here.</p>
            <div class="mt-5 rounded-3xl bg-yellow-50 p-5 text-sm font-medium text-yellow-800">Sedang Dikembangkan</div>
        </div>
    </div>
@endsection
                                    Sedang Dikembangkan
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection