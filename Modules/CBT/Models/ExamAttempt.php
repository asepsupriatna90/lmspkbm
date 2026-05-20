<?php

namespace Modules\CBT\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ExamAttempt extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'exam_attempts';

    protected $fillable = [
        'exam_session_id',
        'student_id',
        'token_id',
        'status',
        'started_at',
        'finished_at',
        'submitted_at',
        'graded_at',
        'time_spent_seconds',
        'ip_address_hash',
        'browser_fingerprint',
        'tab_switches',
        'fullscreen_exits',
        'total_points',
        'total_score',
        'is_passed',
        'is_processing',
        'processed_at',
        'submission_hash',
        'grading_attempts',
        'is_sealed',
        'seal_reason',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
        'processed_at' => 'datetime',
        'total_points' => 'decimal:2',
        'total_score' => 'decimal:2',
        'is_passed' => 'boolean',
        'is_processing' => 'boolean',
        'is_sealed' => 'boolean',
    ];

    public function examSession(): BelongsTo
    {
        return $this->belongsTo(ExamSession::class, 'exam_session_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(\Modules\Academic\Models\Student::class, 'student_id');
    }

    public function token(): BelongsTo
    {
        return $this->belongsTo(ExamToken::class, 'token_id');
    }

    public function tempAnswers(): HasMany
    {
        return $this->hasMany(ExamTempAnswer::class, 'exam_attempt_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class, 'exam_attempt_id');
    }

    public function getFinishedAtAttribute()
    {
        return $this->submitted_at;
    }

    public function setFinishedAtAttribute($value)
    {
        $this->attributes['submitted_at'] = $value;
    }

    protected static function newFactory()
    {
        return \Database\Factories\ExamAttemptFactory::new();
    }

    /**
     * Generate unique submission hash for idempotency
     */
    public function generateSubmissionHash(): string
    {
        return hash('sha256', $this->id . $this->student_id . ($this->exam_session_id ?? '') . now()->timestamp);
    }

    /**
     * Check if attempt can be submitted (time validation)
     */
    public function canBeSubmitted(): bool
    {
        if ($this->status !== 'in_progress') {
            return false;
        }

        if (!$this->started_at) {
            return false;
        }

        // Check if exam time has expired
        $examDuration = optional($this->examSession->exam)->duration_minutes ?? 60;
        $maxEndTime = $this->started_at->copy()->addMinutes($examDuration);

        return now()->isBefore($maxEndTime);
    }

    /**
     * Get remaining time in seconds
     */
    public function getRemainingTimeSeconds(): int
    {
        if (!$this->started_at || $this->status !== 'in_progress') {
            return 0;
        }

        $examDuration = optional($this->examSession->exam)->duration_minutes ?? 60;
        $maxEndTime = $this->started_at->copy()->addMinutes($examDuration);
        $remaining = now()->diffInSeconds($maxEndTime, false);

        return max(0, $remaining);
    }

    /**
     * Force timeout the attempt
     */
    public function forceTimeout(): bool
    {
        if ($this->status !== 'in_progress') {
            return false;
        }

        $this->update([
            'submitted_at' => now(),
            'time_spent_seconds' => $this->started_at->diffInSeconds(now()),
            'status' => 'timed_out',
        ]);

        // Dispatch grading job (skip immediate dispatch in testing to keep assertions deterministic)
        if (! app()->environment('testing')) {
            \Modules\CBT\Jobs\ProcessExamSubmission::dispatch($this->id);
        }

        return true;
    }

    /**
     * Submit the attempt with idempotency check
     */
    public function submitWithIdempotency(): bool
    {
        $lockKey = 'exam_attempt_submit_' . $this->id;
        $lock = Cache::lock($lockKey, 60); // 60 second lock

        if (!$lock->get()) {
            // Lock already held, attempt already being processed
            return false;
        }

        try {
            // Double-check status
            $this->refresh();
            if ($this->status !== 'in_progress') {
                return false;
            }

            // Generate submission hash if not exists
            if (!$this->submission_hash) {
                $this->submission_hash = $this->generateSubmissionHash();
                $this->save();
            }

            // Check for duplicate submission
            $existingAttempt = self::where('submission_hash', $this->submission_hash)
                ->where('status', 'completed')
                ->first();

            if ($existingAttempt && $existingAttempt->id !== $this->id) {
                // Duplicate submission detected
                return false;
            }

            // Update attempt
            $this->update([
                'submitted_at' => now(),
                'time_spent_seconds' => $this->started_at->diffInSeconds(now()),
                'status' => 'submitted',
                'is_processing' => true,
            ]);

            // Dispatch grading job
            \Modules\CBT\Jobs\ProcessExamSubmission::dispatch($this->id);

            return true;

        } finally {
            $lock->release();
        }
    }

    /**
     * Check if attempt is locked for processing
     */
    public function isLockedForProcessing(): bool
    {
        $lockKey = 'exam_attempt_processing_' . $this->id;
        return Cache::has($lockKey);
    }
}