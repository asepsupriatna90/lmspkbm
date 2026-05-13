@extends('cms::layouts.public')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="max-w-2xl">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-teal-700">Pengumuman</p>
        <h1 class="mt-4 text-4xl font-bold text-slate-950">Pengumuman Terbaru</h1>
        <p class="mt-4 text-slate-600">Informasi resmi sekolah, jadwal, dan pemberitahuan penting.</p>
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-2">
        @forelse($announcements as $announcement)
            <a href="{{ route('website.announcement.show', $announcement->id) }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-600">{{ $announcement->type }}</p>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $announcement->priority }}</span>
                </div>
                <h2 class="mt-3 text-xl font-semibold text-slate-950">{{ $announcement->title }}</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($announcement->content, 180) }}</p>
            </a>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 p-8 text-sm text-slate-500">Belum ada pengumuman publik.</div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $announcements->links() }}
    </div>
</section>
@endsection
