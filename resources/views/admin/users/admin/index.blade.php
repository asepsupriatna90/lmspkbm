@extends('layouts.admin')
@section('title', 'Pengguna & Hak Akses')
@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@php
    $createUserModalClass = $openCreateUserModal ? 'modal fade show' : 'modal fade';
    $createUserModalStyle = $openCreateUserModal ? 'display:block;' : 'display:none;';
    $createUserModalAriaHidden = $openCreateUserModal ? 'false' : 'true';
    $editUserModalClass = $openEditUserModal ? 'modal fade show' : 'modal fade';
    $editUserModalStyle = $openEditUserModal ? 'display:block;' : 'display:none;';
    $editUserModalAriaHidden = $openEditUserModal ? 'false' : 'true';
@endphp

<div class="card card-outline card-primary">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0">Pengguna & Hak Akses</h3>
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#createUserModal">
            <i class="fas fa-user-plus mr-1"></i> Tambah Pengguna
        </button>
    </div>
</div>

@if($openCreateUserModal)
<div class="modal fade show" id="createUserModal" tabindex="-1" role="dialog" aria-labelledby="createUserModalLabel" aria-hidden="false" style="display:block;">
@else
<div class="modal fade" id="createUserModal" tabindex="-1" role="dialog" aria-labelledby="createUserModalLabel" aria-hidden="true" style="display:none;">
@endif
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.users.admin.store') }}">
                @csrf
                <input type="hidden" name="form_type" value="create_user">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="createUserModalLabel">Tambah Pengguna</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if($errors->any() && old('form_type') === 'create_user')
                        <div class="alert alert-danger">
                            <strong>Gagal menyimpan pengguna.</strong>
                            <ul class="mb-0 mt-2 pl-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="email@domain.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Role</label>
                                <select name="role" class="form-control @error('role') is-invalid @enderror">
                                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="tutor" {{ old('role') === 'tutor' ? 'selected' : '' }}>Tutor</option>
                                    <option value="siswa" {{ old('role', 'siswa') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($openCreateUserModal)
    <div class="modal-backdrop fade show"></div>
@endif

<!-- Role summary boxes removed as requested -->

@if($openEditUserModal)
<div class="modal fade show" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel" aria-hidden="false" style="display:block;">
@else
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel" aria-hidden="true" style="display:none;">
@endif
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            @if(isset($editingUser) && $editingUser)
                <form method="POST" action="{{ route('admin.users.admin.update', $editingUser) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title" id="editUserModalLabel">Ubah Hak Akses</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" class="form-control" value="{{ $editingUser->name }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" class="form-control" value="{{ $editingUser->email }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Role</label>
                                    <select name="role" class="form-control @error('role') is-invalid @enderror">
                                        <option value="admin" {{ old('role', $editingUser->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="tutor" {{ old('role', $editingUser->role) === 'tutor' ? 'selected' : '' }}>Tutor</option>
                                        <option value="siswa" {{ old('role', $editingUser->role) === 'siswa' ? 'selected' : '' }}>Siswa</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="1" {{ old('status', $editingUser->status ? '1' : '0') === '1' ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ old('status', $editingUser->status ? '1' : '0') === '0' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('admin.users.admin.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-info">Simpan Perubahan</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>

@if($openEditUserModal)
    <div class="modal-backdrop fade show"></div>
@endif

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0">Daftar Pengguna</h3>
        <form method="GET" class="form-inline">
            <div class="input-group input-group-sm mr-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau email">
            </div>
            <select name="role" class="form-control form-control-sm mr-2">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="tutor" {{ request('role') === 'tutor' ? 'selected' : '' }}>Tutor</option>
                <option value="siswa" {{ request('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge badge-{{ $user->role === 'admin' ? 'primary' : ($user->role === 'tutor' ? 'info' : 'success') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $user->status ? 'success' : 'secondary' }}">
                                {{ $user->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>{{ optional($user->created_at)->format('d M Y') }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.users.admin.edit', $user) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.users.admin.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $users->links() }}
    </div>
</div>

@if($openCreateUserModal)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#createUserModal').modal('show');
        });
    </script>
@endif

@if($openEditUserModal)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#editUserModal').modal('show');
        });
    </script>
@endif
@endsection
