<?php

namespace Modules\SystemUpdate\Entities;

use Illuminate\Database\Eloquent\Model;

class SystemUpdateAudit extends Model
{
    protected $table = 'system_update_audits';

    protected $fillable = ['event', 'user_id', 'data'];

    protected $casts = [
        'data' => 'array',
    ];
}
