@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-900 to-green-800 rounded-3xl p-8 text-white">
        <p class="text-sm font-medium text-green-200">Access Control</p>
        <h1 class="text-3xl font-bold mt-2">{{ $title }}</h1>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <p class="text-sm text-green-700">✓ {{ session('success') }}</p>
        </div>
    @endif

    <!-- Users Table -->
    <div class="bg-white rounded-3xl p-8 shadow-sm overflow-hidden">
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-slate-900">Manajemen Pengguna</h2>
            <p class="text-sm text-slate-600">Total {{ $users->total() }} pengguna</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Nama</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Role</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-sm text-slate-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('settings.users.updateRole', $user) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    <select name="role" class="text-sm px-2 py-1 border border-slate-200 rounded-lg">
                                        @foreach($roles as $role)
                                            <option value="{{ $role }}" {{ $user->roles->first()?->name === $role ? 'selected' : '' }}>
                                                {{ ucfirst(str_replace('-', ' ', $role)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="text-sm px-3 py-1 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">Update</button>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    {{ ($user->status ?? 'active') === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($user->status ?? 'active') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex gap-2">
                                    <form action="{{ route('settings.users.toggleActive', $user) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="{{ ($user->status ?? 'active') === 'active' ? 'inactive' : 'active' }}">
                                        <button type="submit" class="text-sm px-3 py-1 border border-slate-200 rounded-lg hover:bg-slate-50">
                                            {{ ($user->status ?? 'active') === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('settings.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm px-3 py-1 bg-red-100 text-red-700 rounded-lg hover:bg-red-200">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-600">
                                Belum ada data pengguna
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Roles Info -->
    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <h2 class="text-xl font-semibold text-slate-900 mb-4">Informasi Role</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                <h3 class="font-semibold text-blue-900 mb-2">Super Admin</h3>
                <p class="text-sm text-blue-700">Akses penuh ke seluruh sistem</p>
            </div>
            <div class="p-4 bg-green-50 rounded-lg border border-green-100">
                <h3 class="font-semibold text-green-900 mb-2">Administrator</h3>
                <p class="text-sm text-green-700">Mengelola sebagian besar modul</p>
            </div>
            <div class="p-4 bg-purple-50 rounded-lg border border-purple-100">
                <h3 class="font-semibold text-purple-900 mb-2">Tutor</h3>
                <p class="text-sm text-purple-700">Membuat materi dan mengelola pembelajaran</p>
            </div>
            <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-100">
                <h3 class="font-semibold text-yellow-900 mb-2">Pengawas</h3>
                <p class="text-sm text-yellow-700">Memonitor pelaksanaan ujian</p>
            </div>
            <div class="p-4 bg-red-50 rounded-lg border border-red-100">
                <h3 class="font-semibold text-red-900 mb-2">Siswa</h3>
                <p class="text-sm text-red-700">Mengikuti pembelajaran dan ujian</p>
            </div>
            <div class="p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                <h3 class="font-semibold text-indigo-900 mb-2">Operator</h3>
                <p class="text-sm text-indigo-700">Mengelola data akademik</p>
            </div>
        </div>
    </div>
</div>
@endsection
