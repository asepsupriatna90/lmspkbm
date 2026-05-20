<?php

namespace Modules\License\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsageTracking extends Model
{
    protected $table = 'usage_tracking';

    protected $fillable = [
        'license_id',
        'period_start',
        'period_end',
        'student_count',
        'tutor_count',
        'storage_used_mb',
        'exam_sessions_count',
        'api_calls_count',
    ];

    protected $casts = [
        'period_start' => 'datetime',
        'period_end' => 'datetime',
        'student_count' => 'integer',
        'tutor_count' => 'integer',
        'storage_used_mb' => 'decimal:2',
        'exam_sessions_count' => 'integer',
        'api_calls_count' => 'integer',
    ];

    /**
     * License yang di-track
     */
    public function license(): BelongsTo
    {
        return $this->belongsTo(License::class, 'license_id');
    }

    /**
     * Check apakah periode tracking sudah berakhir
     */
    public function isExpired(): bool
    {
        return now()->isAfter($this->period_end);
    }

    /**
     * Get durasi periode dalam hari
     */
    public function getPeriodDays(): int
    {
        return $this->period_end->diffInDays($this->period_start);
    }
}
