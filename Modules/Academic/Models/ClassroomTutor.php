<?php

namespace Modules\Academic\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassroomTutor extends Model
{
    use SoftDeletes;
    // TODO: This acts like a pivot; confirm pivot-based queries and update pivot tables if needed.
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
