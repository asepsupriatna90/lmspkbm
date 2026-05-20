<?php

namespace Modules\Installation\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Installation extends Model
{
    use SoftDeletes;

    protected $table = 'system_installations';

    protected $fillable = [
        'installation_id',
        'domain',
        'server_fingerprint',
        'app_name',
        'institution_name',
        'app_version',
        'installed_at',
        'current_plan',
        'status',
    ];

    protected $casts = [
        'installation_id' => 'string',
        'domain' => 'string',
        'server_fingerprint' => 'string',
        'app_name' => 'string',
        'institution_name' => 'string',
        'status' => 'string',
    ];
}
