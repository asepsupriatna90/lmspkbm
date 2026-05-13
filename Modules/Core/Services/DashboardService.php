<?php

namespace Modules\Core\Services;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;
use App\User;

class DashboardService
{
    public function getAdminDashboardData(): array
    {
        return Cache::remember('dashboard.admin.summary', now()->addMinutes(5), function () {
            return [
                'stats' => $this->getSystemStatistics(),
                'academic' => $this->getAcademicOverview(),
                'activities' => $this->getRecentActivities(),
                'quickActions' => $this->getQuickActions(),
                'charts' => $this->getCharts(),
            ];
        });
    }

    private function getSystemStatistics(): array
    {
        return [
            [
                'title' => 'Total Siswa',
                'value' => User::where('role', 'siswa')->count(),
                'icon' => 'fa-users',
                'bgColor' => 'bg-blue-500',
            ],
            [
                'title' => 'Total Tutor',
                'value' => User::where('role', 'tutor')->count(),
                'icon' => 'fa-chalkboard-teacher',
                'bgColor' => 'bg-green-500',
            ],
            [
                'title' => 'Total Kelas',
                'value' => $this->countTableRows('classrooms'),
                'icon' => 'fa-school',
                'bgColor' => 'bg-purple-500',
            ],
            [
                'title' => 'Total Modul LMS',
                'value' => $this->countTableRows('modules'),
                'icon' => 'fa-book',
                'bgColor' => 'bg-indigo-500',
            ],
            [
                'title' => 'Total Ujian CBT',
                'value' => $this->countTableRows('exams'),
                'icon' => 'fa-file-alt',
                'bgColor' => 'bg-amber-500',
            ],
            [
                'title' => 'Total Artikel CMS',
                'value' => $this->countTableRows('posts'),
                'icon' => 'fa-newspaper',
                'bgColor' => 'bg-rose-500',
            ],
        ];
    }

    private function getRecentActivities(): array
    {
        $activities = [];

        $loginActivity = Schema::hasTable('audit_logs')
            ? DB::table('audit_logs')
                ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
                ->where('audit_logs.action', 'login')
                ->orderByDesc('audit_logs.created_at')
                ->select([
                    'audit_logs.created_at',
                    'users.name as user_name',
                    'users.role as user_role',
                    'audit_logs.ip_address',
                ])
                ->first()
            : null;

        if ($loginActivity) {
            $activities[] = [
                'title' => 'User login',
                'description' => ($loginActivity->user_name ?? 'User') . ' masuk ke sistem' . ($loginActivity->ip_address ? ' dari ' . $loginActivity->ip_address : ''),
                'time' => Carbon::parse($loginActivity->created_at)->diffForHumans(),
                'icon' => 'fa-right-to-bracket',
                'color' => 'bg-blue-100 text-blue-600',
            ];
        }

        $latestProgress = Schema::hasTable('learning_progress')
            ? DB::table('learning_progress')
                ->orderByDesc('updated_at')
                ->first()
            : null;

        if ($latestProgress) {
            $latestModuleAccess = $this->resolveLearningProgressActivity($latestProgress);

            if ($latestModuleAccess) {
                $activities[] = [
                    'title' => 'Modul terakhir diakses',
                    'description' => ($latestModuleAccess['student_name'] ?? 'Siswa') . ' membuka ' . ($latestModuleAccess['module_title'] ?? $latestModuleAccess['content_title'] ?? 'konten belajar'),
                    'time' => Carbon::parse($latestModuleAccess['updated_at'])->diffForHumans(),
                    'icon' => 'fa-book-open',
                    'color' => 'bg-green-100 text-green-600',
                ];
            }
        }

        $latestExam = null;

        if (Schema::hasTable('exam_results') && Schema::hasTable('enrollments') && Schema::hasTable('exams')) {
            $latestExam = DB::table('exam_results')
                ->join('exams', 'exam_results.exam_id', '=', 'exams.id')
                ->join('enrollments', 'exam_results.enrollment_id', '=', 'enrollments.id')
                ->leftJoin('users', 'enrollments.siswa_id', '=', 'users.id')
                ->orderByDesc(DB::raw('COALESCE(exam_results.answered_at, exam_results.created_at)'))
                ->select([
                    DB::raw('COALESCE(exam_results.answered_at, exam_results.created_at) as activity_time'),
                    'exams.title as exam_title',
                    'users.name as student_name',
                    'exam_results.points_earned as score',
                ])
                ->first();
        }

        if ($latestExam) {
            $activities[] = [
                'title' => 'Ujian terakhir dilakukan',
                'description' => ($latestExam->student_name ?? 'Siswa') . ' menyelesaikan ' . ($latestExam->exam_title ?? 'ujian') . ' dengan skor ' . number_format((float) $latestExam->score, 2),
                'time' => Carbon::parse($latestExam->activity_time)->diffForHumans(),
                'icon' => 'fa-clipboard-check',
                'color' => 'bg-amber-100 text-amber-600',
            ];
        }

        return $activities;
    }

    private function resolveLearningProgressActivity(object $progress): ?array
    {
        $student = DB::table('enrollments')
            ->leftJoin('users', 'enrollments.siswa_id', '=', 'users.id')
            ->where('enrollments.id', $progress->enrollment_id)
            ->select('users.name as student_name')
            ->first();

        if (!empty($progress->module_id)) {
            $module = DB::table('modules')
                ->leftJoin('users', 'modules.created_by', '=', 'users.id')
                ->where('modules.id', $progress->module_id)
                ->select('modules.title as module_title', 'modules.updated_at')
                ->first();

            if ($module) {
                return [
                    'student_name' => $student->student_name ?? null,
                    'content_title' => $module->module_title ?? null,
                    'module_title' => $module->module_title ?? null,
                    'updated_at' => $progress->updated_at,
                ];
            }
        }

        $contentTitle = null;
        $moduleTitle = null;

        switch ($progress->content_type) {
            case 'material':
                $content = DB::table('materials')
                    ->join('modules', 'materials.module_id', '=', 'modules.id')
                    ->where('materials.id', $progress->material_id)
                    ->select('materials.title as content_title', 'modules.title as module_title')
                    ->first();
                break;
            case 'video':
                $content = DB::table('videos')
                    ->join('modules', 'videos.module_id', '=', 'modules.id')
                    ->where('videos.id', $progress->video_id)
                    ->select('videos.title as content_title', 'modules.title as module_title')
                    ->first();
                break;
            case 'assignment':
                $content = DB::table('assignments')
                    ->join('modules', 'assignments.module_id', '=', 'modules.id')
                    ->where('assignments.id', $progress->assignment_id)
                    ->select('assignments.title as content_title', 'modules.title as module_title')
                    ->first();
                break;
            case 'quiz':
                $content = DB::table('quizzes')
                    ->join('modules', 'quizzes.module_id', '=', 'modules.id')
                    ->where('quizzes.id', $progress->quiz_id)
                    ->select('quizzes.title as content_title', 'modules.title as module_title')
                    ->first();
                break;
            case 'reflection':
                $content = DB::table('reflections')
                    ->join('modules', 'reflections.module_id', '=', 'modules.id')
                    ->where('reflections.id', $progress->reflection_id)
                    ->select('reflections.title as content_title', 'modules.title as module_title')
                    ->first();
                break;
            default:
                $content = null;
        }

        if ($content) {
            $contentTitle = $content->content_title ?? null;
            $moduleTitle = $content->module_title ?? null;
        }

        return [
            'student_name' => $student->student_name ?? null,
            'content_title' => $contentTitle,
            'module_title' => $moduleTitle,
            'updated_at' => $progress->updated_at,
        ];
    }

    private function getQuickActions(): array
    {
        return [
            [
                'title' => 'Modul Pembelajaran',
                'description' => 'Kelola modul LMS',
                'url' => $this->safeRoute('admin.pembelajaran.modules.index'),
                'icon' => 'fa-book',
                'bgColor' => 'bg-blue-500',
            ],
            [
                'title' => 'Struktur Akademik',
                'description' => 'Tahun ajaran, kelas, mapel',
                'url' => $this->safeRoute('admin.academic.tahun-ajaran.index'),
                'icon' => 'fa-university',
                'bgColor' => 'bg-indigo-500',
            ],
            [
                'title' => 'Bank Soal CBT',
                'description' => 'Kelola soal ujian online',
                'url' => $this->safeRoute('admin.cbt.question-banks.index'),
                'icon' => 'fa-clipboard-list',
                'bgColor' => 'bg-green-500',
            ],
            [
                'title' => 'Artikel Website',
                'description' => 'Publikasi artikel CMS',
                'url' => $this->safeRoute('admin.website.articles.index'),
                'icon' => 'fa-newspaper',
                'bgColor' => 'bg-rose-500',
            ],
            [
                'title' => 'Pengumuman',
                'description' => 'Informasi penting sistem',
                'url' => $this->safeRoute('admin.website.announcements.index'),
                'icon' => 'fa-bullhorn',
                'bgColor' => 'bg-amber-500',
            ],
        ];
    }

    private function safeRoute(string $name): string
    {
        return Route::has($name) ? route($name) : '#';
    }

    private function getCharts(): array
    {
        return [
            'learning_progress' => $this->buildDailySeries(
                'learning_progress',
                'updated_at',
                7,
                'Progress Belajar Siswa',
                'Selesai'
            ),
            'lms_activity' => $this->buildDailySeries(
                'learning_progress',
                'updated_at',
                7,
                'Aktivitas LMS Harian',
                'Aktivitas'
            ),
            'exam_stats' => $this->buildDailySeries(
                'exam_results',
                'answered_at',
                7,
                'Statistik Ujian',
                'Ujian'
            ),
        ];
    }

    private function getAcademicOverview(): array
    {
        $activeYear = Schema::hasTable('tahun_ajarans')
            ? DB::table('tahun_ajarans')->where('status', 'active')->orderByDesc('id')->first()
            : null;

        $activeSemester = Schema::hasTable('semesters')
            ? DB::table('semesters')->where('status', 'active')->orderByDesc('id')->first()
            : null;

        $packageDistribution = Schema::hasTable('classrooms')
            ? DB::table('pakets')
                ->leftJoin('classrooms', 'pakets.id', '=', 'classrooms.paket_id')
                ->select('pakets.nama', DB::raw('COUNT(classrooms.id) as classes_count'))
                ->groupBy('pakets.id', 'pakets.nama')
                ->orderBy('pakets.order')
                ->get()
            : collect();

        $studentDistribution = Schema::hasTable('classrooms') && Schema::hasTable('enrollments')
            ? DB::table('pakets')
                ->leftJoin('classrooms', 'pakets.id', '=', 'classrooms.paket_id')
                ->leftJoin('enrollments', 'classrooms.id', '=', 'enrollments.kelas_id')
                ->select('pakets.nama', DB::raw('COUNT(enrollments.id) as students_count'))
                ->groupBy('pakets.id', 'pakets.nama')
                ->orderBy('pakets.order')
                ->get()
            : collect();

        return [
            'activeYear' => $activeYear,
            'activeSemester' => $activeSemester,
            'packageDistribution' => $packageDistribution,
            'studentDistribution' => $studentDistribution,
            'subjectCoverage' => Schema::hasTable('classroom_subjects') ? DB::table('classroom_subjects')->count() : 0,
            'scheduleOverview' => Schema::hasTable('schedules') ? DB::table('schedules')->count() : 0,
        ];
    }

    private function countTableRows(string $table): int
    {
        if (!Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);

        if (Schema::hasColumn($table, 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query->count();
    }

    private function buildDailySeries(string $table, string $dateColumn, int $days, string $title, string $seriesLabel): array
    {
        $period = CarbonPeriod::create(now()->subDays($days - 1)->startOfDay(), '1 day', now()->endOfDay());
        $labels = [];
        $values = [];

        if (!Schema::hasTable($table)) {
            foreach ($period as $date) {
                $labels[] = $date->format('d M');
                $values[] = 0;
            }

            return [
                'title' => $title,
                'seriesLabel' => $seriesLabel,
                'labels' => $labels,
                'values' => $values,
                'max' => 1,
            ];
        }

        foreach ($period as $date) {
            $dateKey = $date->format('Y-m-d');
            $labels[] = $date->format('d M');
            $values[] = (int) DB::table($table)
                ->whereDate($dateColumn, $dateKey)
                ->count();
        }

        return [
            'title' => $title,
            'seriesLabel' => $seriesLabel,
            'labels' => $labels,
            'values' => $values,
            'max' => max($values) > 0 ? max($values) : 1,
        ];
    }
}
