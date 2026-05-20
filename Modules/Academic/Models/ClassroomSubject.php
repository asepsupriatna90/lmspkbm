<?php

namespace Modules\Academic\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassroomSubject extends Model
{
    use SoftDeletes;
    // TODO: Pivot compatibility required - ensure belongsToMany usages filter via pivot table, not soft-delete this model unexpectedly.
    protected $table = 'classroom_subjects';

    protected $fillable = [
        'classroom_id',
        'subject_id',
        'tutor_id',
        'weekly_hours',
        'status',
        'schedule',
        'metadata',
    ];

    protected $casts = [
        'schedule' => 'array',
        'metadata' => 'array',
    ];

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'classroom_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
}
