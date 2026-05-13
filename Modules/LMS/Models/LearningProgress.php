<?php

namespace Modules\LMS\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningProgress extends Model
{
    protected $table = 'learning_progress';

    protected $fillable = [
        'enrollment_id',
        'user_id',
        'module_id',
        'content_type',
        'status',
        'progress_percentage',
        'started_at',
        'completed_at',
        'time_spent',
        'attempts_count',
        'score',
        'grade',
        'notes',
        'answers',
        'metadata',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'answers' => 'array',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(LearningModule::class, 'module_id');
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(\Modules\Enrollment\Models\Enrollment::class, 'enrollment_id');
    }
}


