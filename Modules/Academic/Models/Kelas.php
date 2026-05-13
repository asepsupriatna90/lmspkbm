<?php

namespace Modules\Academic\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Academic\Models\Paket;
use Modules\Academic\Models\Semester;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama',
        'paket_id',
        'semester_id',
        'tutor_id',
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
        return $this->belongsTo(User::class, 'tutor_id');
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



