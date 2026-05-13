{{-- Student Sidebar Navigation --}}
<aside class="main-sidebar sidebar-dark-success elevation-4">
    <a href="{{ url('/') }}" class="brand-link text-center">
        <span class="brand-text font-weight-bold">PKBM THI</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- ===== DASHBOARD ===== -->
                <li class="nav-item">
                    <a href="{{ url('/siswa/dashboard') }}" class="nav-link {{ request()->is('siswa/dashboard*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- ===== LMS MENU (STUDENT) ===== -->
                <li class="nav-item {{ request()->is('siswa/lms*') ? 'has-treeview menu-open' : 'has-treeview' }}">
                    <button type="button" class="nav-link w-full text-left {{ request()->is('siswa/lms*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                            Pembelajaran
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </button>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('siswa.lms.modules') }}" class="nav-link">
                                <i class="nav-icon fas fa-graduation-cap"></i>
                                <p>Modul Pembelajaran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('siswa.lms.progress') }}" class="nav-link">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>Progress Saya</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('siswa.lms.grades') }}" class="nav-link">
                                <i class="nav-icon fas fa-star"></i>
                                <p>Nilai</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ===== CBT MENU (STUDENT) ===== -->
                <li class="nav-item {{ request()->is('siswa/cbt*') ? 'has-treeview menu-open' : 'has-treeview' }}">
                    <button type="button" class="nav-link w-full text-left {{ request()->is('siswa/cbt*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>
                            Ujian
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </button>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <span class="nav-link text-gray-400 cursor-not-allowed">
                                <i class="nav-icon fas fa-pencil-alt"></i>
                                <p>Ujian Tersedia <span class="ml-2 text-xs uppercase">Coming Soon</span></p>
                            </span>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link text-gray-400 cursor-not-allowed">
                                <i class="nav-icon fas fa-check-circle"></i>
                                <p>Hasil Ujian <span class="ml-2 text-xs uppercase">Coming Soon</span></p>
                            </span>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>
