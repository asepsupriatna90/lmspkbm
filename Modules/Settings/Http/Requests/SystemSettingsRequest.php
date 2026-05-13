<?php

namespace Modules\Settings\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SystemSettingsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'app_debug' => 'nullable|boolean',
            'maintenance_mode' => 'nullable|boolean',
            'log_level' => 'required|in:emergency,alert,critical,error,warning,notice,info,debug',
            'cache_driver' => 'required|in:file,redis,memcached,database,array',
            'queue_driver' => 'required|in:sync,database,redis,beanstalkd',
        ];
    }
}
