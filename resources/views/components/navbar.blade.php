{{-- Base Navbar Component --}}
@php($attributes = $attributes ?? new \Illuminate\View\ComponentAttributeBag())
@props([
    'title' => 'Dashboard',
    'bgColor' => 'bg-white',
    'borderColor' => 'border-light',
    'textColor' => 'text-dark',
    'showSearch' => false,
    'showNotifications' => false,
    'showUserMenu' => true,
    'extraActions' => [],
])

<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container-fluid px-3">
        <div class="d-flex align-items-center">
            <button id="sidebarToggle" class="btn btn-light d-lg-none me-2" aria-label="Toggle sidebar" x-on:click.prevent="sidebarOpen = !sidebarOpen" x-bind:aria-expanded="sidebarOpen">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
            <div>
                <h5 class="mb-0 {{ trim($textColor) }}">{{ $title }}</h5>
                <small class="text-muted">Selamat datang di panel {{ auth()->user()->role ?? 'pengguna' }}.</small>
            </div>
        </div>

        <div class="d-flex align-items-center ms-auto gap-2">
            @if($showSearch)
                <form class="d-none d-md-flex align-items-center border rounded-3 bg-white px-2">
                    <i class="fas fa-search text-muted"></i>
                    <input type="search" placeholder="Cari fitur atau data" class="form-control form-control-sm ms-2 border-0" aria-label="Search">
                </form>
            @endif

            @foreach($extraActions as $action)
                <button type="button" onclick="{{ $action['onclick'] ?? '' }}" class="btn btn-light btn-sm rounded-circle" aria-label="{{ $action['title'] ?? 'Action' }}">
                    <i class="{{ $action['icon'] }}"></i>
                </button>
            @endforeach

            @if($showNotifications)
                <div class="dropdown">
                    <button class="btn btn-light position-relative" id="notificationsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown" style="min-width: 18rem;">
                        <li class="dropdown-header">Notifikasi</li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <button type="button" class="dropdown-item">
                                <strong>Siswa baru mendaftar</strong>
                                <div class="text-muted small">2 menit lalu</div>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item">
                                <strong>Tugas dikumpulkan</strong>
                                <div class="text-muted small">1 jam lalu</div>
                            </button>
                        </li>
                    </ul>
                </div>
            @endif

            @if($showUserMenu)
                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;"><i class="fas fa-user"></i></span>
                        <span class="d-none d-sm-inline-block me-2">{{ auth()->user()->name ?? 'Pengguna' }}</span>
                        <i class="fas fa-chevron-down small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                        <li><h6 class="dropdown-header">Akun</h6></li>
                        <li>
                            <button type="button" class="dropdown-item">Masih dalam pengembangan</button>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </li>
                    </ul>
                </div>
            @endif
        </div>
    </div>
</nav>

 