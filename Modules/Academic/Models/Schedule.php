<?php

namespace Modules\Academic\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;
    // TODO: Schedules are time-based; archiving policy may be preferred over soft-deletes for old schedules.
    protected $table = 'schedules';

    protected $fillable = [
        'classroom_id',
        'subject_id',
        'tutor_id',
        'day_of_week',
        'start_time',
        'end_time',
        'mode',
        'room',
        'notes',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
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
