<?php

namespace Modules\Academic\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicCalendar extends Model
{
    use SoftDeletes;
    // TODO: Calendar events may need archival/retention rules; consider scheduled purge instead of hard delete.
    protected $table = 'academic_calendars';

    protected $fillable = [
        'tahun_ajaran_id',
        'semester_id',
        'title',
        'event_date',
        'start_date',
        'end_date',
        'type',
        'description',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'event_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }
}
