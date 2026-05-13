<?php

namespace Modules\Academic\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassroomTutor extends Model
{
    protected $table = 'classroom_tutors';

    protected $fillable = [
        'classroom_id',
        'tutor_id',
        'status',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'classroom_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
}
