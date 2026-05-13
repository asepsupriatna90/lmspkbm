<?php

namespace Modules\Settings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LearningSettingsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'default_semester' => 'required|integer|min:1|max:4',
            'module_approval_required' => 'nullable|boolean',
            'auto_mark_complete' => 'nullable|boolean',
            'min_attendance_percentage' => 'required|numeric|min:0|max:100',
            'passing_grade' => 'required|numeric|min:0|max:100',
            'sequential_learning' => 'nullable|boolean',
            'module_lock_enabled' => 'nullable|boolean',
            'video_streaming_quality' => 'required|in:low,medium,high,auto',
            'upload_max_size' => 'required|integer|min:1|max:1000',
            'enable_peer_review' => 'nullable|boolean',
        ];
    }
}
