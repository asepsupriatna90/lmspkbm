@extends('layouts.admin')
@section('title', 'Pengguna & Hak Akses')
@section('content')
<div class="row">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Role Sistem</h3>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($roleDefinitions as $role)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="font-weight-bold">{{ $role['label'] }}</div>
                                    <div class="text-muted small">{{ $role['description'] }}</div>
                                </div>
                                <span class="badge badge-secondary text-uppercase">{{ $role['role'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Matriks Hak Akses</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Fitur</th>
                            <th>Admin</th>
                            <th>Tutor</th>
                            <th>Siswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissionMatrix as $item)
                            <tr>
                                <td>{{ $item['fitur'] }}</td>
                                <td><span class="badge badge-{{ $item['admin'] === 'Ya' ? 'success' : 'secondary' }}">{{ $item['admin'] }}</span></td>
                                <td><span class="badge badge-{{ $item['tutor'] === 'Ya' ? 'success' : ($item['tutor'] === 'Terbatas' ? 'warning' : 'secondary') }}">{{ $item['tutor'] }}</span></td>
                                <td><span class="badge badge-{{ $item['siswa'] === 'Ya' ? 'success' : 'secondary' }}">{{ $item['siswa'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
