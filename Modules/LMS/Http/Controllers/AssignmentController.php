<?php

namespace Modules\LMS\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\LMS\Http\Requests\StoreAssignmentSubmissionRequest;
use Modules\LMS\Models\Assignment;
use Modules\LMS\Models\AssignmentSubmission;

class AssignmentController extends Controller
{
    public function submit(StoreAssignmentSubmissionRequest $request, $id)
    {
        $user = $request->user();
        $assignment = Assignment::findOrFail($id);
        $existingSubmission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('siswa_id', $user->id)
            ->first();

        $data = $request->validated();
        $now = now();

        if ($assignment->status !== 'published') {
            return back()->withErrors(['assignment' => 'Tugas belum tersedia.']);
        }

        if ($assignment->due_date && $now->greaterThan($assignment->due_date) && ! $assignment->allow_late_submission) {
            return back()->withErrors(['assignment' => 'Batas waktu pengumpulan sudah lewat.']);
        }

        if ($request->hasFile('submission_file')) {
            if ($existingSubmission && $existingSubmission->file_path) {
                Storage::disk('public')->delete($existingSubmission->file_path);
            }

            $path = $request->file('submission_file')->store('lms/assignments', 'public');
            $data['file_path'] = $path;
        }

        $data['assignment_id'] = $assignment->id;
        $data['siswa_id'] = $user->id;
        $data['status'] = $assignment->due_date && $now->greaterThan($assignment->due_date) ? 'late' : 'submitted';

        if ($data['status'] === 'late' && ! $assignment->allow_late_submission) {
            return back()->withErrors(['assignment' => 'Tugas ini tidak menerima pengumpulan terlambat.']);
        }

        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'siswa_id' => $user->id],
            $data
        );

        return back()->with('success', 'Assignment submitted');
    }
}
