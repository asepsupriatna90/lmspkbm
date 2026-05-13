<?php

namespace Modules\LMS\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\LMS\Models\AssignmentSubmission;

class GradeAssignmentSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && in_array($this->user()->role, ['admin', 'tutor'], true);
    }

    public function rules(): array
    {
        $submission = AssignmentSubmission::with('assignment')->find($this->route('submission'));
        $maxScore = $submission && $submission->assignment ? (int) $submission->assignment->max_score : 100;

        return [
            'score' => 'required|integer|min:0|max:' . $maxScore,
            'feedback' => 'nullable|string',
        ];
    }
}