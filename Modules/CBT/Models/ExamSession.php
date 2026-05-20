<?php

namespace Modules\CBT\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamSession extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'exam_sessions';

    protected $fillable = [
        'exam_id',
        'classroom_id',
        'start_time',
        'end_time',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function result(): HasOne
    {
        return $this->hasOne(ExamResult::class, 'exam_session_id');
    }

    protected static function newFactory()
    {
        return \Database\Factories\ExamSessionFactory::new();
    }
}


