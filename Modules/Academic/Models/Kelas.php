<?php

namespace Modules\Academic\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Academic\Models\Paket;
use Modules\Academic\Models\Semester;

class Kelas extends Model
{
    use SoftDeletes;

    protected $table = 'classrooms';

    protected $fillable = [
        'paket_id',
        'semester_id',
        'tutor_id',
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class, 'tutor_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_classrooms')
                    ->withPivot('status', 'enrolled_at')
                    ->withTimestamps();
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'classroom_subjects', 'classroom_id', 'subject_id');
    }

    public function classroomSubjects(): HasMany
    {
        return $this->hasMany(ClassroomSubject::class, 'classroom_id');
    }

    public function tutors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'classroom_tutors', 'classroom_id', 'tutor_id');
    }
}



