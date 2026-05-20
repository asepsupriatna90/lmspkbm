<?php

namespace Modules\CBT\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamTempAnswer extends Model
{
    use SoftDeletes;
    protected $table = 'exam_temp_answers';

    protected $fillable = [
        'exam_attempt_id',
        'question_id',
        'student_answer',
        'metadata',
        'saved_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'saved_at' => 'datetime',
    ];

    public function attempt()
    {
        return $this->belongsTo(\Modules\CBT\Models\ExamAttempt::class, 'exam_attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(\Modules\CBT\Models\Question::class, 'question_id');
    }
}
