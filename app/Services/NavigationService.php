<?php
/**
 * NAVIGATION CONFIGURATION — Dynamic Menu System
 *
 * Centralizes menu structure for all roles.
 * Automatically handles:
 * - Role-based menu visibility
 * - Feature gating (license-based)
 * - Active route highlighting
 * - Menu grouping and organization
 *
 * Usage:
 * $menu = NavigationService::getMenuForRole('admin');
 * $menu = NavigationService::getMenuForRole('siswa');
 */

namespace App\Services;

use Modules\License\Facades\FeatureGate;

class NavigationService
{
    /**
     * Get menu structure for a specific role
     *
     * @param string $role admin|tutor|pengawas|siswa
     * @return array Menu structure
     */
    public static function getMenuForRole(string $role): array
    {
        $allMenus = static::getAllMenus();
        return $allMenus[$role] ?? [];
    }

    /**
     * Build complete menu structure for all roles
     *
     * @return array
     */
    private static function getAllMenus(): array
    {
        return [
            /**
             * ADMIN MENU
             * Full platform access (subject to feature gates)
             */
            'admin' => [
                [
                    'label' => 'Dashboard',
                    'icon' => 'fas fa-home',
                    'route' => 'admin.dashboard',
                    'active' => 'admin.dashboard',
                ],
                [
                    'label' => 'Akademik',
                    'icon' => 'fas fa-book',
                    'submenu' => [
                        ['label' => 'Tahun Ajaran', 'route' => 'admin.academic.tahun-ajaran.index', 'active' => 'admin.academic.tahun-ajaran.*'],
                        ['label' => 'Semester', 'route' => 'admin.academic.semester.index', 'active' => 'admin.academic.semester.*'],
                        ['label' => 'Paket', 'route' => 'admin.academic.paket.index', 'active' => 'admin.academic.paket.*'],
                        ['label' => 'Kelas', 'route' => 'admin.academic.kelas.index', 'active' => 'admin.academic.kelas.*'],
                        ['label' => 'Mata Pelajaran', 'route' => 'admin.subjects.index', 'active' => 'admin.subjects.*'],
                        ['label' => 'Jadwal', 'route' => 'admin.schedules.index', 'active' => 'admin.schedules.*'],
                    ],
                ],
                [
                    'label' => 'Website',
                    'icon' => 'fas fa-globe',
                    'submenu' => [
                        ['label' => 'Artikel', 'route' => 'admin.cms.posts.index', 'active' => 'admin.cms.posts.*'],
                        ['label' => 'Pengumuman', 'route' => 'admin.cms.announcements.index', 'active' => 'admin.cms.announcements.*'],
                        ['label' => 'Halaman', 'route' => 'admin.cms.pages.index', 'active' => 'admin.cms.pages.*'],
                        ['label' => 'Galeri', 'route' => 'admin.cms.gallery.index', 'active' => 'admin.cms.gallery.*'],
                        ['label' => 'Banner', 'route' => 'admin.cms.banners.index', 'active' => 'admin.cms.banners.*'],
                    ],
                ],
                [
                    'label' => 'Pembelajaran',
                    'icon' => 'fas fa-graduation-cap',
                    'feature' => 'lms',  // Feature gate check
                    'submenu' => [
                        ['label' => 'Modul', 'route' => 'admin.pembelajaran.modules.index', 'active' => 'admin.pembelajaran.modules.*'],
                        ['label' => 'Tugas', 'route' => 'admin.pembelajaran.assignments.index', 'active' => 'admin.pembelajaran.assignments.*'],
                        ['label' => 'Quiz', 'route' => 'admin.pembelajaran.quizzes.index', 'active' => 'admin.pembelajaran.quizzes.*'],
                        ['label' => 'Progress', 'route' => 'admin.pembelajaran.progress.index', 'active' => 'admin.pembelajaran.progress.*'],
                        ['label' => 'Sertifikat', 'route' => 'admin.pembelajaran.certificates.index', 'active' => 'admin.pembelajaran.certificates.*'],
                    ],
                ],
                [
                    'label' => 'Ujian',
                    'icon' => 'fas fa-file-alt',
                    'feature' => 'cbt',  // Premium feature
                    'submenu' => [
                        ['label' => 'Bank Soal', 'route' => 'admin.cbt.question-banks.index', 'active' => 'admin.cbt.question-banks.*'],
                        ['label' => 'Paket Ujian', 'route' => 'admin.cbt.exams.index', 'active' => 'admin.cbt.exams.*'],
                        ['label' => 'Sesi Ujian', 'route' => 'admin.cbt.tokens.index', 'active' => 'admin.cbt.tokens.*'],
                        ['label' => 'Token', 'route' => 'admin.cbt.tokens.index', 'active' => 'admin.cbt.tokens.*'],
                        ['label' => 'Hasil', 'route' => 'admin.cbt.results.index', 'active' => 'admin.cbt.results.*'],
                    ],
                ],
                [
                    'label' => 'Data Pengguna',
                    'icon' => 'fas fa-users',
                    'submenu' => [
                        ['label' => 'Siswa', 'route' => 'admin.users.students.index', 'active' => 'admin.users.students.*'],
                        ['label' => 'Tutor', 'route' => 'admin.users.tutors.index', 'active' => 'admin.users.tutors.*'],
                        ['label' => 'Pengawas', 'route' => 'admin.academic.supervisors.index', 'active' => 'admin.academic.supervisors.*'],
                    ],
                ],
                [
                    'label' => 'Pengaturan',
                    'icon' => 'fas fa-cog',
                    'submenu' => [
                        ['label' => 'Profil Institusi', 'route' => 'settings.profile.index', 'active' => 'settings.profile.*'],
                        ['label' => 'Pengguna & Role', 'route' => 'settings.users.index', 'active' => 'settings.users.*'],
                        ['label' => 'Lisensi', 'route' => 'settings.license.index', 'active' => 'settings.license.*'],
                        ['label' => 'Website', 'route' => 'settings.website.index', 'active' => 'settings.website.*'],
                        ['label' => 'Sistem', 'route' => 'settings.system.index', 'active' => 'settings.system.*'],
                        ['label' => 'Update Manager', 'route' => 'admin.settings.update_manager.index', 'active' => 'admin.settings.update_manager.*'],
                    ],
                ],
            ],

            /**
             * TUTOR MENU
             */
            'tutor' => [
                [
                    'label' => 'Dashboard',
                    'icon' => 'fas fa-home',
                    'route' => 'tutor.dashboard',
                    'active' => 'tutor.dashboard',
                ],
                [
                    'label' => 'Kelas Saya',
                    'icon' => 'fas fa-book',
                    'route' => 'tutor.classrooms.index',
                    'active' => 'tutor.classrooms.*',
                ],
                [
                    'label' => 'Pembelajaran',
                    'icon' => 'fas fa-graduation-cap',
                    'submenu' => [
                        ['label' => 'Modul Saya', 'route' => 'tutor.modules.index', 'active' => 'tutor.modules.*'],
                        ['label' => 'Tugas Masuk', 'route' => 'tutor.submissions.index', 'active' => 'tutor.submissions.*'],
                        ['label' => 'Penilaian', 'route' => 'tutor.grading.index', 'active' => 'tutor.grading.*'],
                    ],
                ],
                [
                    'label' => 'Ujian',
                    'icon' => 'fas fa-file-alt',
                    'feature' => 'cbt',
                    'submenu' => [
                        ['label' => 'Bank Soal', 'route' => 'tutor.questions.index', 'active' => 'tutor.questions.*'],
                        ['label' => 'Hasil Ujian', 'route' => 'tutor.exam-results.index', 'active' => 'tutor.exam-results.*'],
                    ],
                ],
            ],

            /**
             * PENGAWAS MENU
             */
            'pengawas' => [
                [
                    'label' => 'Dashboard',
                    'icon' => 'fas fa-home',
                    'route' => 'pengawas.dashboard',
                    'active' => 'pengawas.dashboard',
                ],
                [
                    'label' => 'Ujian',
                    'icon' => 'fas fa-file-alt',
                    'feature' => 'cbt',
                    'submenu' => [
                        ['label' => 'Jadwal Pengawasan', 'route' => 'pengawas.schedule.index', 'active' => 'pengawas.schedule.*'],
                        ['label' => 'Monitor Ujian', 'route' => 'pengawas.monitoring.index', 'active' => 'pengawas.monitoring.*'],
                        ['label' => 'Laporan', 'route' => 'pengawas.reports.index', 'active' => 'pengawas.reports.*'],
                    ],
                ],
            ],

            /**
             * SISWA MENU
             */
            'siswa' => [
                [
                    'label' => 'Dashboard',
                    'icon' => 'fas fa-home',
                    'route' => 'siswa.dashboard',
                    'active' => 'siswa.dashboard',
                ],
                [
                    'label' => 'Pembelajaran',
                    'icon' => 'fas fa-graduation-cap',
                    'submenu' => [
                        ['label' => 'Kelas', 'route' => 'student.classrooms.index', 'active' => 'student.classrooms.*'],
                        ['label' => 'Modul', 'route' => 'student.modules.index', 'active' => 'student.modules.*'],
                        ['label' => 'Tugas Saya', 'route' => 'student.assignments.index', 'active' => 'student.assignments.*'],
                        ['label' => 'Quiz', 'route' => 'student.quizzes.index', 'active' => 'student.quizzes.*'],
                    ],
                ],
                [
                    'label' => 'Ujian',
                    'icon' => 'fas fa-file-alt',
                    'feature' => 'cbt',
                    'submenu' => [
                        ['label' => 'Jadwal', 'route' => 'student.exams.schedule', 'active' => 'student.exams.*'],
                        ['label' => 'Hasil Ujian', 'route' => 'student.exams.results', 'active' => 'student.exams.results'],
                    ],
                ],
                [
                    'label' => 'Progres',
                    'icon' => 'fas fa-chart-line',
                    'submenu' => [
                        ['label' => 'Status Belajar', 'route' => 'student.progress.index', 'active' => 'student.progress.*'],
                        ['label' => 'Sertifikat', 'route' => 'student.certificates.index', 'active' => 'student.certificates.*'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Filter menu by feature gates
     *
     * @param array $menu
     * @return array Filtered menu
     */
    public static function filterByFeatureGates(array $menu): array
    {
        return collect($menu)->filter(function ($item) {
            // If item has feature gate requirement
            if (isset($item['feature'])) {
                // Check if feature is accessible
                if (!FeatureGate::check($item['feature'])) {
                    return false;
                }
            }

            // If item has submenu, filter it
            if (isset($item['submenu'])) {
                $item['submenu'] = static::filterByFeatureGates($item['submenu']);
                // Hide parent if all children are hidden
                if (empty($item['submenu'])) {
                    return false;
                }
            }

            return true;
        })->values()->all();
    }

    /**
     * Check if a route is currently active
     *
     * @param string $routePattern Route pattern (supports wildcards: admin.*)
     * @return bool
     */
    public static function isRouteActive(string $routePattern): bool
    {
        $currentRoute = request()->route()->getName();

        // If pattern contains wildcard, use pattern matching
        if (strpos($routePattern, '*') !== false) {
            $pattern = str_replace('*', '.*', $routePattern);
            return preg_match("/{$pattern}/", $currentRoute);
        }

        // Exact match
        return $currentRoute === $routePattern;
    }

    /**
     * Get breadcrumbs from current route
     *
     * @return array Breadcrumb array
     */
    public static function getBreadcrumbs(): array
    {
        $routeName = optional(request()->route())->getName();
        if (! $routeName) {
            return [];
        }

        $menus = static::getAllMenus();

        // Recursive search for a matching menu path
        $search = function ($items, $parents = []) use (&$search, $routeName) {
            foreach ($items as $item) {
                $currentParents = $parents;
                if (isset($item['label'])) {
                    $currentParents[] = [
                        'label' => $item['label'],
                        'route' => $item['route'] ?? null,
                    ];
                }

                // Check explicit route match
                if (isset($item['route']) && $item['route'] === $routeName) {
                    return $currentParents;
                }

                // Check active pattern match
                if (isset($item['active'])) {
                    $pattern = str_replace('*', '.*', $item['active']);
                    if (preg_match("/{$pattern}/", $routeName)) {
                        return $currentParents;
                    }
                }

                // Recurse into submenu
                if (isset($item['submenu']) && is_array($item['submenu'])) {
                    $found = $search($item['submenu'], $currentParents);
                    if (! empty($found)) {
                        return $found;
                    }
                }
            }

            return [];
        };

        // Search across all role menus
        foreach ($menus as $role => $items) {
            $result = $search($items, []);
            if (! empty($result)) {
                return $result;
            }
        }

        return [];
    }
}
