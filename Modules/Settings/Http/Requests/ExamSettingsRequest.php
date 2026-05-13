<?php

namespace Modules\Settings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExamSettingsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'default_exam_duration' => 'required|integer|min:15|max:480',
            'token_expiration_hours' => 'required|integer|min:1|max:72',
            'fullscreen_mode_required' => 'nullable|boolean',
            'tab_switch_detection' => 'nullable|boolean',
            'camera_detection_required' => 'nullable|boolean',
            'auto_submit_on_timeout' => 'nullable|boolean',
            'show_answers_after_exam' => 'nullable|boolean',
            'allow_review_answers' => 'nullable|boolean',
            'passing_score_percentage' => 'required|numeric|min:0|max:100',
            'negative_marking_enabled' => 'nullable|boolean',
            'question_randomization' => 'nullable|boolean',
            'show_score_immediately' => 'nullable|boolean',
        ];
    }
}
