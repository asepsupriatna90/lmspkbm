<?php

namespace Modules\LMS\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssignmentRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && $this->user()->can('manage modules');
    }

    public function rules()
    {
        return [
            'module_id' => 'required|exists:modules,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'instructions' => 'nullable|string',
            'type' => 'required|in:text,file,link,mixed',
            'status' => 'required|in:draft,published,closed',
            'due_date' => 'nullable|date',
            'max_score' => 'nullable|integer|min:1|max:1000',
            'is_mandatory' => 'sometimes|boolean',
            'allow_late_submission' => 'sometimes|boolean',
            'late_penalty_percentage' => 'nullable|numeric|min:0|max:100',
            'allowed_file_types' => 'nullable|array',
            'max_file_size' => 'nullable|integer|min:1',
            'published_at' => 'nullable|date',
        ];
    }
}
