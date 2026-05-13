<?php

namespace Modules\LMS\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialRequest extends FormRequest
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
            'content' => 'nullable|string',
            'summary' => 'nullable|string',
            'order' => 'nullable|integer|min:1',
            'type' => 'required|in:text,document,link,embed',
            'file' => 'nullable|file|max:10240',
            'is_downloadable' => 'sometimes|boolean',
            'estimated_read_time' => 'nullable|integer|min:1',
        ];
    }
}
