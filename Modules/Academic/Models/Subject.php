<?php

namespace Modules\Academic\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $table = 'subjects';

    protected $fillable = [
        'name',
        'code',
        'description',
        'color',
        'credit_hours',
        'type',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];

    public function classroomSubjects(): HasMany
    {
        return $this->hasMany(ClassroomSubject::class, 'subject_id');
    }

    public function classrooms(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'classroom_subjects', 'subject_id', 'classroom_id');
    }
}
