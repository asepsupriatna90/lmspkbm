<?php

namespace Modules\Academic\Services;

use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Academic\Models\Kelas;
use Modules\Academic\Models\Paket;
use Modules\Academic\Models\Semester;
use Modules\Academic\Models\TahunAjaran;

class AcademicStructureService
{
    public function overview(): array
    {
        $activeYear = TahunAjaran::where('status', 'active')->latest('id')->first();
        $activeSemester = Semester::where('status', 'active')->latest('id')->first();

        return [
            'activeYear' => $activeYear,
            'activeSemester' => $activeSemester,
            'totals' => [
                'years' => TahunAjaran::count(),
                'semesters' => Semester::count(),
                'pakets' => Paket::count(),
                'classes' => Kelas::count(),
                'subjects' => Schema::hasTable('subjects') ? DB::table('subjects')->count() : 0,
                'schedules' => Schema::hasTable('schedules') ? DB::table('schedules')->count() : 0,
            ],
            'packageDistribution' => DB::table('pakets')
                ->leftJoin('classrooms', 'pakets.id', '=', 'classrooms.paket_id')
                ->select('pakets.nama', DB::raw('COUNT(classrooms.id) as classes_count'))
                ->groupBy('pakets.id', 'pakets.nama')
                ->orderBy('pakets.order')
                ->get(),
            'subjectCoverage' => Schema::hasTable('classroom_subjects')
                ? DB::table('classroom_subjects')
                    ->leftJoin('subjects', 'classroom_subjects.subject_id', '=', 'subjects.id')
                    ->select('subjects.name', DB::raw('COUNT(classroom_subjects.id) as usage_count'))
                    ->groupBy('subjects.id', 'subjects.name')
                    ->orderByDesc('usage_count')
                    ->limit(6)
                    ->get()
                : collect(),
            'todaySchedules' => Schema::hasTable('schedules')
                ? DB::table('schedules')
                    ->leftJoin('classrooms', 'schedules.classroom_id', '=', 'classrooms.id')
                    ->leftJoin('subjects', 'schedules.subject_id', '=', 'subjects.id')
                    ->leftJoin('users', 'schedules.tutor_id', '=', 'users.id')
                    ->where('schedules.day_of_week', strtolower(now()->format('l')))
                    ->select([
                        'classrooms.nama as class_name',
                        'subjects.name as subject_name',
                        'users.name as tutor_name',
                        'schedules.start_time',
                        'schedules.end_time',
                        'schedules.mode',
                    ])
                    ->orderBy('schedules.start_time')
                    ->get()
                : collect(),
        ];
    }

    public function dashboardForTutor(User $user): array
    {
        return [
            'assignedClasses' => Kelas::with(['paket', 'semester'])
                ->where('tutor_id', $user->id)
                ->orderBy('nama')
                ->get(),
            'assignedSubjects' => Schema::hasTable('classroom_subjects')
                ? DB::table('classroom_subjects')
                    ->leftJoin('classrooms', 'classroom_subjects.classroom_id', '=', 'classrooms.id')
                    ->leftJoin('subjects', 'classroom_subjects.subject_id', '=', 'subjects.id')
                    ->where('classroom_subjects.tutor_id', $user->id)
                    ->select('classrooms.nama as class_name', 'subjects.name as subject_name', 'classroom_subjects.weekly_hours')
                    ->orderBy('classrooms.nama')
                    ->get()
                : collect(),
            'scheduleToday' => Schema::hasTable('schedules')
                ? DB::table('schedules')
                    ->leftJoin('classrooms', 'schedules.classroom_id', '=', 'classrooms.id')
                    ->leftJoin('subjects', 'schedules.subject_id', '=', 'subjects.id')
                    ->where('schedules.tutor_id', $user->id)
                    ->where('schedules.day_of_week', strtolower(now()->format('l')))
                    ->select('classrooms.nama as class_name', 'subjects.name as subject_name', 'schedules.start_time', 'schedules.end_time', 'schedules.mode')
                    ->orderBy('schedules.start_time')
                    ->get()
                : collect(),
        ];
    }

    public function dashboardForStudent(User $user): array
    {
        $enrollment = DB::table('enrollments')
            ->leftJoin('classrooms', 'enrollments.classroom_id', '=', 'classrooms.id')
            ->leftJoin('pakets', 'classrooms.paket_id', '=', 'pakets.id')
            ->leftJoin('semesters', 'classrooms.semester_id', '=', 'semesters.id')
            ->where('enrollments.siswa_id', $user->id)
            ->whereIn('enrollments.status', ['active', 'enrolled'])
            ->select('classrooms.nama as class_name', 'pakets.nama as package_name', 'semesters.nama as semester_name', 'enrollments.classroom_id')
            ->orderByDesc('enrollments.id')
            ->first();

        $subjects = $enrollment && Schema::hasTable('classroom_subjects')
            ? DB::table('classroom_subjects')
                ->leftJoin('subjects', 'classroom_subjects.subject_id', '=', 'subjects.id')
                ->where('classroom_subjects.classroom_id', $enrollment->classroom_id)
                ->where('classroom_subjects.status', 'active')
                ->select('subjects.name', 'classroom_subjects.weekly_hours')
                ->orderBy('subjects.name')
                ->get()
            : collect();

        $todaySchedule = $enrollment && Schema::hasTable('schedules')
            ? DB::table('schedules')
                ->leftJoin('subjects', 'schedules.subject_id', '=', 'subjects.id')
                ->where('schedules.classroom_id', $enrollment->classroom_id)
                ->where('schedules.day_of_week', strtolower(now()->format('l')))
                ->select('subjects.name as subject_name', 'schedules.start_time', 'schedules.end_time', 'schedules.mode')
                ->orderBy('schedules.start_time')
                ->get()
            : collect();

        return [
            'enrollment' => $enrollment,
            'subjects' => $subjects,
            'todaySchedule' => $todaySchedule,
            'semesterProgress' => Schema::hasTable('learning_progress')
                ? DB::table('learning_progress')
                    ->leftJoin('modules', 'learning_progress.module_id', '=', 'modules.id')
                    ->leftJoin('classrooms', 'modules.classroom_id', '=', 'classrooms.id')
                    ->where('learning_progress.user_id', $user->id)
                    ->select(DB::raw('COUNT(learning_progress.id) as progress_count'))
                    ->first()
                : null,
        ];
    }
}
