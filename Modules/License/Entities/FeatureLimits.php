<?php

namespace Modules\License\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Subscription\Entities\Plan;

class FeatureLimits extends Model
{
    protected $table = 'feature_limits';

    protected $fillable = [
        'plan_id',
        'feature_key',
        'is_enabled',
        'limit_value',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'limit_value' => 'integer',
    ];

    /**
     * Plan yang memiliki feature limit ini
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    /**
     * Get limit value untuk feature tertentu pada plan
     * Jika null, berarti unlimited
     */
    public function getLimitValue(): ?int
    {
        return $this->is_enabled ? $this->limit_value : null;
    }

    /**
     * Check apakah feature aktif
     */
    public function isActive(): bool
    {
        return $this->is_enabled;
    }
}
