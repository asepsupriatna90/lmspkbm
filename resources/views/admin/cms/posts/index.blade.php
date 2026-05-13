@extends('layouts.admin')

@php use Illuminate\Support\Str; @endphp

@section('title','Posts - CMS')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h2 class="text-xl font-semibold">Artikel / Posts</h2>
    <a href="{{ route('admin.cms.posts.create') }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded">Buat Artikel</a>
</div>

<div class="bg-white shadow rounded-lg">
    <div class="p-4">
        <form method="GET" class="flex space-x-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau excerpt" class="border rounded px-3 py-2 flex-1">
            <select name="status" class="border rounded px-2 py-2">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status')==='draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ request('status')==='published' ? 'selected' : '' }}>Published</option>
            </select>
            <button class="px-3 py-2 bg-gray-800 text-white rounded">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($posts as $post)
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $post->title }}</div>
                        <div class="text-xs text-gray-500">{{ Str::limit($post->excerpt, 120) }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $post->category?->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($post->status === 'published')
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Published</span>
                        @elseif($post->status === 'draft')
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Draft</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded text-xs">{{ ucfirst($post->status) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ optional($post->created_at)->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-right text-sm">
                        <a href="{{ route('admin.cms.posts.edit', $post) }}" class="text-indigo-600 mr-2">Edit</a>
                        <form action="{{ route('admin.cms.posts.destroy', $post) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus artikel?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada artikel.</td>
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
