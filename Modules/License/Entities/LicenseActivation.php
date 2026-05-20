<?php

namespace Modules\License\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LicenseActivation extends Model
{
    protected $table = 'license_activations';

    protected $fillable = [
        'license_id',
        'domain_activated',
        'ip_address',
        'hardware_fingerprint',
        'activated_at',
        'last_heartbeat_at',
        'is_active',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'last_heartbeat_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * License yang diaktifkan
     */
    public function license(): BelongsTo
    {
        return $this->belongsTo(License::class, 'license_id');
    }

    /**
     * Check apakah aktivasi masih valid (heartbeat recent)
     */
    public function isStale(int $staleAfterSeconds = 86400): bool // 24 jam
    {
        if (!$this->last_heartbeat_at) {
            return true;
        }

        return $this->last_heartbeat_at->addSeconds($staleAfterSeconds)->isPast();
    }

    /**
     * Update heartbeat timestamp
     */
    public function recordHeartbeat(): void
    {
        $this->update(['last_heartbeat_at' => now()]);
    }
}
