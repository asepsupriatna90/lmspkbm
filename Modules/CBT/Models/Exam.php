<?php

namespace Modules\CBT\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'exams';

    protected $fillable = [
        'subject_id',
        'title',
        'duration_minutes',
        'total_score',
        'passing_score',
        'shuffle_questions',
        'show_result',
        'status',
    ];

    protected $casts = [
        'shuffle_questions' => 'boolean',
        'show_result' => 'boolean',
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(ExamSession::class, 'exam_id');
    }

    public function questionBanks(): HasMany
    {
        return $this->hasMany(QuestionBank::class, 'exam_id');
    }

    protected static function newFactory()
    {
        return \Database\Factories\ExamFactory::new();
    }
}


