@extends('cms::layouts.public')

@section('content')
<section class="mx-auto max-w-4xl px-4 py-20 sm:px-6 lg:px-8">
    <a href="{{ route('website.announcements') }}" class="text-sm font-semibold text-teal-600">&larr; Kembali ke Pengumuman</a>
    <article class="mt-6 rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-600">{{ $announcement->type }}</p>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $announcement->priority }}</span>
        </div>
        <h1 class="mt-4 text-4xl font-bold text-slate-950">{{ $announcement->title }}</h1>
        <p class="mt-4 text-sm text-slate-500">{{ optional($announcement->published_at)->format('d M Y H:i') }}</p>
        <div class="prose mt-8 max-w-none prose-slate">
            {!! nl2br(e($announcement->content)) !!}
        </div>
    </article>
</section>
@endsection
