<?php

namespace Modules\LMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttempt extends Model
{
    protected $table = 'quiz_attempts';

    protected $casts = [
        'answers' => 'array',
        'attempted_at' => 'datetime',
    ];

    protected $fillable = ['quiz_id','siswa_id','answers','score','passed','duration_seconds','attempted_at'];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }
}
