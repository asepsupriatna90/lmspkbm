<?php

namespace Modules\LMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    protected $table = 'assignments';

    protected $fillable = [
        'title',
        'description',
        'instructions',
        'module_id',
        'created_by',
        'type',
        'status',
        'due_date',
        'max_score',
        'is_mandatory',
        'allow_late_submission',
        'late_penalty_percentage',
        'allowed_file_types',
        'max_file_size',
        'rubrics',
        'metadata',
        'published_at',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'is_mandatory' => 'boolean',
        'allow_late_submission' => 'boolean',
        'allowed_file_types' => 'array',
        'rubrics' => 'array',
        'metadata' => 'array',
        'published_at' => 'datetime',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(LearningModule::class, 'module_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'assignment_id');
    }
}


