<?php

namespace Modules\LMS\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id' => 'required|exists:subjects,id',
            'order' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,published,archived',
            'description' => 'nullable|string',
            'estimated_duration' => 'nullable|integer|min:1',
            'is_mandatory' => 'sometimes|boolean',
        ];
    }
}
