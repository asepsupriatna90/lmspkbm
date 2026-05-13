<?php

namespace Modules\Core\Http\Controllers\Siswa;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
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
     * Display student dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = request()->user();
        $kelasIds = \Modules\Enrollment\Models\Enrollment::where('siswa_id', $user->id)
            ->whereIn('status', ['active', 'enrolled'])
            ->pluck('kelas_id')
            ->toArray();

        $modules = LearningModule::with(['kelas'])
            ->whereIn('classroom_id', $kelasIds)
            ->where('status', 'published')
            ->orderBy('order')
            ->limit(6)
            ->get();

        $academic = $this->academicService->dashboardForStudent($user);

        return view('lms::student.dashboard', [
            'layout' => 'layouts.student',
            'modules' => $modules,
            'academic' => $academic,
        ]);
    }
}