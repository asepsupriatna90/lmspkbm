<?php

namespace Modules\Settings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IntegrationSettingsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'whatsapp_gateway_enabled' => 'nullable|boolean',
            'whatsapp_api_key' => 'nullable|string|max:191',
            'whatsapp_phone_number' => 'nullable|string|max:20',
            'smtp_host' => 'required|string|max:191',
            'smtp_port' => 'required|integer|min:1|max:65535',
            'smtp_username' => 'required|string|max:191',
            'smtp_password' => 'required|string|max:191',
            'smtp_from_address' => 'required|email|max:191',
            'smtp_from_name' => 'required|string|max:191',
            'google_drive_enabled' => 'nullable|boolean',
            'google_drive_api_key' => 'nullable|string|max:500',
            'youtube_api_enabled' => 'nullable|boolean',
            'youtube_api_key' => 'nullable|string|max:500',
            'firebase_enabled' => 'nullable|boolean',
            'firebase_api_key' => 'nullable|string|max:500',
        ];
    }
}
