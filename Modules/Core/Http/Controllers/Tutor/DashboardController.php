<?php

namespace Modules\Core\Http\Controllers\Tutor;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\Models\AssignmentSubmission;
use Modules\LMS\Models\LearningModule;
use Modules\Academic\Services\AcademicStructureService;

class DashboardController extends Controller
{
    protected AcademicStructureService $academicService;

    public function __construct(AcademicStructureService $academicService)
    {
        $this->academicService = $academicService;
    }

    /**
     * Display tutor dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = auth()->user();

        $modules = LearningModule::with(['kelas'])
            ->where('created_by', $user->id)
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        $pendingGrading = AssignmentSubmission::whereNull('score')->count();
        $academic = $this->academicService->dashboardForTutor($user);

        return view('lms::student.dashboard', [
            'layout' => 'layouts.tutor',
            'modules' => $modules,
            'academic' => $academic,
            'tutorStats' => [
                'modules' => $modules->count(),
                'grading' => $pendingGrading,
                'progress' => \Modules\LMS\Models\LearningProgress::count(),
            ],
        ]);
    }
}