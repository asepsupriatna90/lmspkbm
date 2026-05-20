<?php

namespace Modules\License\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Subscription\Entities\Plan;

class License extends Model
{
    use SoftDeletes;

    protected $table = 'licenses';

    protected $fillable = [
        'license_key',
        'installation_id',
        'domain',
        'institution_name',
        'plan_id',
        'status',
        'license_type',
        'activated_at',
        'expires_at',
        'grace_period_until',
        'last_verified_at',
        'offline_cache_expires_at',
        'license_path',
        'signature',
        'highest_known_timestamp',
        'max_installations',
        'is_transferable',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
        'grace_period_until' => 'datetime',
        'last_verified_at' => 'datetime',
        'offline_cache_expires_at' => 'datetime',
        'highest_known_timestamp' => 'datetime',
        'is_transferable' => 'boolean',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
