<?php

namespace Modules\LMS\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\LMS\Http\Requests\GradeAssignmentSubmissionRequest;
use Modules\LMS\Models\Assignment;
use Modules\LMS\Models\AssignmentSubmission;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::withCount('submissions')->with('module')->orderBy('created_at', 'desc')->get();

        return view('lms::tutor.assignments.index', compact('assignments'));
    }

    public function submissions(Request $request, $id)
    {
        $assignment = Assignment::with(['module', 'submissions.siswa'])->findOrFail($id);
        $status = $request->string('status')->toString();
        $search = $request->string('q')->toString();

        $submissionsQuery = $assignment->submissions()->with('siswa')->latest();

        if (in_array($status, ['submitted', 'graded', 'late'], true)) {
            $submissionsQuery->where('status', $status);
        }

        if ($search !== '') {
            $submissionsQuery->whereHas('siswa', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            });
        }

        $submissions = $submissionsQuery->get();
        $submittedCount = $assignment->submissions()->where('status', 'submitted')->count();
        $gradedCount = $assignment->submissions()->where('status', 'graded')->count();
        $lateCount = $assignment->submissions()->where('status', 'late')->count();

        return view('lms::tutor.assignments.submissions', compact('assignment', 'submissions', 'submittedCount', 'gradedCount', 'lateCount', 'status', 'search'));
    }

    public function grade(GradeAssignmentSubmissionRequest $request, $submission)
    {
        $submission = AssignmentSubmission::with('assignment')->findOrFail($submission);
        $submission->update([
            'score' => $request->validated()['score'],
            'feedback' => $request->validated()['feedback'] ?? null,
            'status' => 'graded',
        ]);

        return back()->with('success', 'Submission graded');
    }
}