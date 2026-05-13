<?php

namespace Modules\LMS\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\LMS\Http\Requests\GradeAssignmentSubmissionRequest;
use Modules\LMS\Http\Requests\StoreAssignmentRequest;
use Modules\LMS\Models\AssignmentSubmission;
use Modules\LMS\Models\Assignment;
use Modules\LMS\Models\LearningModule;

class AssignmentController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Assignment::class);

        $assignments = Assignment::with('module')->orderBy('order')->get();
        return view('lms::admin.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $this->authorize('create', Assignment::class);

        $modules = LearningModule::orderBy('order')->get();
        return view('lms::admin.assignments.create', compact('modules'));
    }

    public function store(StoreAssignmentRequest $request)
    {
        $this->authorize('create', Assignment::class);

        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['is_mandatory'] = $request->boolean('is_mandatory', true);
        $data['allow_late_submission'] = $request->boolean('allow_late_submission', false);
        $data['max_score'] = $data['max_score'] ?? 100;
        $data['late_penalty_percentage'] = $data['late_penalty_percentage'] ?? 0;
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        $data['instructions'] = $data['instructions'] ?? null;
        $data['due_date'] = $data['due_date'] ?? null;
        $data['allowed_file_types'] = $data['allowed_file_types'] ?? null;
        $data['max_file_size'] = $data['max_file_size'] ?? null;
        $data['rubrics'] = $data['rubrics'] ?? null;
        $data['metadata'] = $data['metadata'] ?? null;

        Assignment::create($data);

        return redirect()->route('admin.pembelajaran.assignments.index')->with('success', 'Assignment created');
    }

    public function edit($id)
    {
        $assignment = Assignment::findOrFail($id);
        $this->authorize('update', $assignment);

        $modules = LearningModule::orderBy('order')->get();
        return view('lms::admin.assignments.edit', compact('assignment', 'modules'));
    }

    public function update(StoreAssignmentRequest $request, $id)
    {
        $assignment = Assignment::findOrFail($id);
        $this->authorize('update', $assignment);

        $data = $request->validated();
        $data['is_mandatory'] = $request->boolean('is_mandatory', true);
        $data['allow_late_submission'] = $request->boolean('allow_late_submission', false);
        $data['max_score'] = $data['max_score'] ?? $assignment->max_score ?? 100;
        $data['late_penalty_percentage'] = $data['late_penalty_percentage'] ?? $assignment->late_penalty_percentage ?? 0;
        $data['published_at'] = $data['status'] === 'published' ? ($assignment->published_at ?? now()) : null;
        $data['instructions'] = $data['instructions'] ?? null;
        $data['due_date'] = $data['due_date'] ?? null;
        $data['allowed_file_types'] = $data['allowed_file_types'] ?? null;
        $data['max_file_size'] = $data['max_file_size'] ?? null;
        $data['rubrics'] = $data['rubrics'] ?? null;
        $data['metadata'] = $data['metadata'] ?? null;

        $assignment->update($data);

        return redirect()->route('admin.pembelajaran.assignments.index')->with('success', 'Assignment updated');
    }

    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);
        $this->authorize('delete', $assignment);

        $assignment->delete();
        return redirect()->route('admin.pembelajaran.assignments.index')->with('success', 'Assignment deleted');
    }

    public function submissions($id)
    {
        $assignment = Assignment::with(['module', 'submissions.siswa'])->findOrFail($id);
        $this->authorize('update', $assignment);

        $submissions = $assignment->submissions()->with('siswa')->latest()->get();

        return view('lms::admin.assignments.submissions', compact('assignment', 'submissions'));
    }

    public function grade(GradeAssignmentSubmissionRequest $request, $submissionId)
    {
        $submission = AssignmentSubmission::with('assignment')->findOrFail($submissionId);
        $this->authorize('update', $submission->assignment);

        $submission->update([
            'score' => $request->validated()['score'],
            'feedback' => $request->validated()['feedback'] ?? null,
            'status' => 'graded',
        ]);

        return back()->with('success', 'Submission graded');
    }
}
