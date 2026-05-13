<?php

namespace Modules\Settings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'school_name' => 'required|string|max:191',
            'school_npsn' => 'nullable|string|max:20',
            'school_address' => 'required|string|max:500',
            'school_city' => 'required|string|max:100',
            'school_province' => 'required|string|max:100',
            'school_phone' => 'required|string|max:20',
            'school_email' => 'required|email|max:191',
            'school_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'school_favicon' => 'nullable|image|mimes:jpeg,png,jpg,ico|max:512',
            'principal_name' => 'required|string|max:191',
            'principal_nip' => 'nullable|string|max:50',
            'operator_name' => 'required|string|max:191',
            'operator_phone' => 'required|string|max:20',
        ];
    }
}
