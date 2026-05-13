<?php

namespace Modules\Settings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WebsiteSettingsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'site_name' => 'required|string|max:191',
            'site_description' => 'required|string|max:500',
            'site_url' => 'required|url',
            'seo_title' => 'required|string|max:191',
            'seo_description' => 'required|string|max:160',
            'seo_keywords' => 'required|string|max:191',
            'ga_tracking_id' => 'nullable|string|max:50',
            'show_testimonials' => 'nullable|boolean',
            'show_statistics' => 'nullable|boolean',
            'maintenance_mode' => 'nullable|boolean',
        ];
    }
}
