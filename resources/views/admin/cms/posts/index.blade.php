@extends('layouts.app')

@php use Illuminate\Support\Str; @endphp

@section('title','Posts - CMS')

@section('content')
<div class="mb-4 d-flex align-items-center justify-content-between">
    <h2 class="h5 fw-semibold mb-0">Artikel / Posts</h2>
    <a href="{{ route(\\Illuminate\\Support\\Facades\\Route::has('admin.cms.posts.create') ? 'admin.cms.posts.create' : 'admin.cms.posts.create') }}" class="btn btn-primary">Buat Artikel</a>
</div>

<div class="bg-white shadow rounded-lg">
    <div class="p-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau excerpt" class="form-control me-2">
            <select name="status" class="form-select me-2">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status')==='draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ request('status')==='published' ? 'selected' : '' }}>Published</option>
            </select>
            <button class="btn btn-dark">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-3 py-2 small text-muted text-start">Judul</th>
                    <th class="px-3 py-2 small text-muted text-start">Kategori</th>
                    <th class="px-3 py-2 small text-muted text-start">Status</th>
                    <th class="px-3 py-2 small text-muted text-start">Dibuat</th>
                    <th class="px-3 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td class="px-3 py-2">
                        <div class="fw-semibold small">{{ $post->title }}</div>
                        <div class="small text-muted">{{ Str::limit($post->excerpt, 120) }}</div>
                    </td>
                    <td class="px-3 py-2 small text-secondary">{{ $post->category?->name ?? '-' }}</td>
                    <td class="px-3 py-2 small">
                        @if($post->status === 'published')
                            <span class="badge bg-success">Published</span>
                        @elseif($post->status === 'draft')
                            <span class="badge bg-warning text-dark">Draft</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($post->status) }}</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 small text-secondary">{{ optional($post->created_at)->format('d M Y') }}</td>
                    <td class="px-3 py-2 text-end small">
                        <a href="{{ route(\\Illuminate\\Support\\Facades\\Route::has('admin.cms.posts.edit') ? 'admin.cms.posts.edit' : 'admin.cms.posts.edit', $post) }}" class="link-primary me-2">Edit</a>
                        <form action="{{ route(\\Illuminate\\Support\\Facades\\Route::has('admin.cms.posts.destroy') ? 'admin.cms.posts.destroy' : 'admin.cms.posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-link text-danger p-0">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-3 py-5 text-center text-muted">Belum ada artikel.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection
