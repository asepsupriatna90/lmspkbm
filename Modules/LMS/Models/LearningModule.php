<?php

namespace Modules\LMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Academic\Models\Kelas;
use Modules\Academic\Models\Subject;
use Modules\LMS\Models\Assignment;
use Modules\LMS\Models\LearningProgress;
use Modules\LMS\Models\Material;
use Modules\LMS\Models\Quiz;
use Modules\LMS\Models\Reflection;
use Modules\LMS\Models\Video;

class LearningModule extends Model
{
    protected $table = 'modules';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'classroom_id',
        'subject_id',
        'created_by',
        'order',
        'status',
        'is_mandatory',
        'estimated_duration',
        'learning_objectives',
        'prerequisites',
        'metadata',
        'published_at',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'learning_objectives' => 'array',
        'prerequisites' => 'array',
        'metadata' => 'array',
        'published_at' => 'datetime',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'classroom_id');
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'classroom_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'module_id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class, 'module_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'module_id');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class, 'module_id');
    }

    public function reflections(): HasMany
    {
        return $this->hasMany(Reflection::class, 'module_id');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LearningProgress::class, 'module_id');
    }

    public function getNamaAttribute(): string
    {
        return (string) $this->attributes['title'];
    }

    public function getKelasIdAttribute(): ?int
    {
        return $this->attributes['classroom_id'] ?? null;
    }

    public function getUrutanAttribute(): int
    {
        return (int) ($this->attributes['order'] ?? 1);
    }

    public function getIsPublishedAttribute(): bool
    {
        return ($this->attributes['status'] ?? 'draft') === 'published';
    }
}



