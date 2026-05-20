<?php

namespace Modules\CBT\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamAnswer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'exam_attempt_id',
        'question_id',
        'student_answer',
        'correct_answer',
        'is_correct',
        'points_earned',
        'max_points',
        'time_spent_seconds',
        'metadata',
        'grading_status',
        'grading_notes',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'points_earned' => 'decimal:2',
        'max_points' => 'decimal:2',
        'time_spent_seconds' => 'integer',
        'metadata' => 'array',
    ];

    public function examAttempt()
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}