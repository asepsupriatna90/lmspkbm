<?php

namespace Modules\Academic\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory, SoftDeletes;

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

    // TODO: Subjects may be referenced by many pivot tables; ensure pivot records handle soft-deleted subjects.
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

    protected static function newFactory()
    {
        return \Database\Factories\SubjectFactory::new();
    }
}
