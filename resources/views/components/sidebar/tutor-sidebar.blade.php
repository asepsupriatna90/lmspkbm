{{-- Tutor Sidebar Navigation --}}
<aside class="main-sidebar sidebar-dark-info elevation-4">
    <a href="{{ url('/') }}" class="brand-link text-center">
        <span class="brand-text font-weight-bold">PKBM THI</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- ===== DASHBOARD ===== -->
                <li class="nav-item">
                    <a href="{{ url('/tutor/dashboard') }}" class="nav-link {{ request()->is('tutor/dashboard*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- ===== LMS MENU (TUTOR) ===== -->
                <li class="nav-item {{ request()->is('tutor/lms*') || request()->is('tutor/classes*') ? 'has-treeview menu-open' : 'has-treeview' }}">
                    <button type="button" class="nav-link w-full text-left {{ request()->is('tutor/lms*') || request()->is('tutor/classes*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                            LMS
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </button>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <span class="nav-link text-gray-400 cursor-not-allowed">
                                <i class="nav-icon fas fa-school"></i>
                                <p>Kelas Saya <span class="ml-2 text-xs uppercase">Coming Soon</span></p>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/tutor/lms/modules') }}" class="nav-link">
                                <i class="nav-icon fas fa-graduation-cap"></i>
                                <p>Modul Pembelajaran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/tutor/lms/assignments') }}" class="nav-link">
                                <i class="nav-icon fas fa-tasks"></i>
                                <p>Tugas Siswa</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/tutor/lms/quizzes') }}" class="nav-link">
                                <i class="nav-icon fas fa-question-circle"></i>
                                <p>Quiz</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/tutor/lms/grades') }}" class="nav-link">
                                <i class="nav-icon fas fa-star"></i>
                                <p>Nilai</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/tutor/lms/discussions') }}" class="nav-link">
                                <i class="nav-icon fas fa-comments"></i>
                                <p>Diskusi</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ===== CBT MENU (TUTOR) ===== -->
                <li class="nav-item {{ request()->is('tutor/cbt*') ? 'has-treeview menu-open' : 'has-treeview' }}">
                    <button type="button" class="nav-link w-full text-left {{ request()->is('tutor/cbt*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>
                            CBT
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </button>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <span class="nav-link text-gray-400 cursor-not-allowed">
                                <i class="nav-icon fas fa-pencil-alt"></i>
                                <p>Ujian <span class="ml-2 text-xs uppercase">Coming Soon</span></p>
                            </span>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link text-gray-400 cursor-not-allowed">
                                <i class="nav-icon fas fa-question-circle"></i>
                                <p>Bank Soal <span class="ml-2 text-xs uppercase">Coming Soon</span></p>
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
