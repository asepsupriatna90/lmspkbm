<?php

namespace Modules\LMS\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Academic\Services\AcademicStructureService;
use Modules\LMS\Models\AssignmentSubmission;
use Modules\LMS\Models\LearningModule;
use Modules\LMS\Services\LearningService;

class StudentController extends Controller
{
    protected $learningService;
    protected AcademicStructureService $academicService;

    public function __construct(LearningService $learningService, AcademicStructureService $academicService)
    {
        $this->learningService = $learningService;
        $this->academicService = $academicService;
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $layout = $this->resolveLayout($user->role ?? null);

        // List modules for the kelas(es) the student is enrolled in
        $kelasIds = \Modules\Enrollment\Models\Enrollment::where('siswa_id', $user->id)
            ->whereIn('status', ['active','enrolled'])
            ->pluck('kelas_id')
            ->toArray();

        $modules = LearningModule::with(['kelas', 'materials', 'assignments', 'quizzes'])
            ->whereIn('classroom_id', $kelasIds)
            ->where('status', 'published')
            ->orderBy('order')
            ->get();

        $academic = $this->academicService->dashboardForStudent($user);

        return view('lms::student.dashboard', compact('modules', 'layout', 'academic'));
    }

    public function modules(Request $request)
    {
        $role = $request->user()->role ?? null;

        if ($role === 'tutor') {
            return view('lms::portal.section', [
                'layout' => 'layouts.tutor',
                'title' => 'Modul',
                'headline' => 'Manajemen Modul Tutor',
                'message' => 'Di halaman ini tutor mengelola modul, materi, tugas, dan quiz yang terhubung ke kelasnya.',
            ]);
        }

        return $this->dashboard($request);
    }

    public function materials(Request $request)
    {
        return view('lms::portal.section', [
            'layout' => $this->resolveLayout($request->user()->role ?? null),
            'title' => 'Materi',
            'headline' => 'Materi Pembelajaran',
            'message' => 'Daftar materi, video, PDF, dan konten teks akan tampil di sini setelah tutor mengaktifkannya.',
        ]);
    }

    public function assignments(Request $request)
    {
        return view('lms::portal.section', [
            'layout' => $this->resolveLayout($request->user()->role ?? null),
            'title' => 'Tugas',
            'headline' => 'Tugas Siswa',
            'message' => 'Tugas yang harus dikumpulkan akan muncul di halaman ini.',
        ]);
    }

    public function quizzes(Request $request)
    {
        return view('lms::portal.section', [
            'layout' => $this->resolveLayout($request->user()->role ?? null),
            'title' => 'Quiz',
            'headline' => 'Quiz Aktif',
            'message' => 'Quiz yang tersedia untuk kelas ini akan ditampilkan di sini.',
        ]);
    }

    public function progress(Request $request)
    {
        return view('lms::portal.section', [
            'layout' => $this->resolveLayout($request->user()->role ?? null),
            'title' => 'Progress',
            'headline' => 'Progress Belajar',
            'message' => 'Ringkasan progress per modul akan muncul di sini.',
        ]);
    }

    public function grades(Request $request)
    {
        return view('lms::portal.section', [
            'layout' => $this->resolveLayout($request->user()->role ?? null),
            'title' => 'Nilai',
            'headline' => 'Nilai Pembelajaran',
            'message' => 'Nilai tugas, quiz, dan progress akhir akan ditampilkan di halaman ini.',
        ]);
    }

    public function certificates(Request $request)
    {
        return view('lms::portal.section', [
            'layout' => $this->resolveLayout($request->user()->role ?? null),
            'title' => 'Sertifikat',
            'headline' => 'Sertifikat Penyelesaian',
            'message' => 'Sertifikat otomatis akan tersedia setelah modul dan nilai dinyatakan selesai.',
        ]);
    }

    public function showModule(Request $request, $id)
    {
        $user = $request->user();
        $module = LearningModule::with(['materials', 'assignments'])->findOrFail($id);

        $progress = $this->learningService->getProgress($user, $module);
        $submissions = AssignmentSubmission::where('siswa_id', $user->id)
            ->whereIn('assignment_id', $module->assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        return view('lms::student.module', compact('module', 'progress', 'submissions'));
    }

    public function markComplete(Request $request, $id)
    {
        $user = $request->user();
        $module = LearningModule::findOrFail($id);

        $progress = $this->learningService->markProgress($user, $module, 'completed');

        return redirect()->route('lms.student.module.show', ['id' => $module->id])
            ->with('success', 'Module marked complete');
    }

    private function resolveLayout(?string $role): string
    {
        if ($role === 'admin') {
            return 'layouts.admin';
        }

        if ($role === 'tutor') {
            return 'layouts.tutor';
        }

        return 'layouts.student';
    }
}
