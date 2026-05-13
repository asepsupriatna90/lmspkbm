<?php

namespace Modules\LMS\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\LMS\Models\Assignment;

class StoreAssignmentSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $assignment = Assignment::find($this->route('id'));

        return $this->user()
            && $this->user()->role === 'siswa'
            && $assignment
            && $this->user()->can('submit', $assignment);
    }

    public function rules(): array
    {
        $assignment = Assignment::find($this->route('id'));
        $rules = [
            'answer_text' => 'nullable|string',
            'submission_file' => 'nullable|file',
        ];

        if ($assignment) {
            if (in_array($assignment->type, ['text', 'mixed'], true)) {
                $rules['answer_text'] = 'required|string';
            }

            if (in_array($assignment->type, ['file', 'mixed'], true)) {
                $rules['submission_file'] = 'required|file';
            }

            if ($assignment->max_file_size) {
                $rules['submission_file'] .= '|max:' . (int) $assignment->max_file_size;
            } else {
                $rules['submission_file'] .= '|max:10240';
            }
        }

        return $rules;
    }
}