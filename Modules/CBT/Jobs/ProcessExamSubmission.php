<?php

namespace Modules\CBT\Jobs;

use App\Jobs\BaseJob;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\CBT\Models\ExamTempAnswer;
use Throwable;

class ProcessExamSubmission extends BaseJob implements ShouldBeUnique
{
    // BaseJob already includes Dispatchable, InteractsWithQueue, Queueable, SerializesModels

    public int $attemptId;
    public $tries = 5;
    public $backoff = [10, 30, 60];

    public function __construct(int $attemptId)
    {
        $this->attemptId = $attemptId;
        $this->onQueue('grading');
    }

    public function handle()
    {
        $lockKey = 'exam_attempt_processing_' . $this->attemptId;
        $queueName = $this->queue ?? 'grading';
        $waitStart = microtime(true);
        $lockAcquiredAt = null;
        $lockReleasedAt = null;
        $waitMs = 0;
        $holdMs = 0;
        $contention = 0;
        $maxWaitMs = 5000; // 5s max wait for lock

        $lock = Cache::lock($lockKey, 300);

        while (! $lock->get()) {
            $contention++;
            usleep(100000); // 100ms
            if ((microtime(true) - $waitStart) * 1000 > $maxWaitMs) {
                Log::warning(json_encode([
                    'event' => 'lock_contention_timeout',
                    'attempt_id' => $this->attemptId,
                    'queue' => $queueName,
                    'wait_ms' => (int)((microtime(true) - $waitStart) * 1000),
                    'contention_count' => $contention,
                    'memory_mb' => round(memory_get_usage(true)/1048576,2),
                    'retry_count' => $this->attempts(),
                ]));
                try { Cache::increment('metrics:cbt:lock_contention_count'); } catch (Throwable $_) {}
                return;
            }
        }

        $lockAcquiredAt = microtime(true);
        $waitMs = (int)(($lockAcquiredAt - $waitStart) * 1000);
        try { Cache::increment('metrics:cbt:lock_contention_count', $contention); } catch (Throwable $_) {}
        Log::info(json_encode([
            'event' => 'lock_acquired',
            'attempt_id' => $this->attemptId,
            'queue' => $queueName,
            'wait_ms' => $waitMs,
            'contention_count' => $contention,
            'lock_acquired_at' => $lockAcquiredAt,
            'memory_mb' => round(memory_get_usage(true)/1048576,2),
            'retry_count' => $this->attempts(),
        ]));

        $start = microtime(true);

        try {
            DB::transaction(function () {
                $attempt = DB::table('exam_attempts')
                    ->where('id', $this->attemptId)
                    ->lockForUpdate()
                    ->first();
                if (! $attempt) {
                    return;
                }

                // Ensure the student still exists and is active (not trashed/inactive)
                $student = \App\Support\UserResolver::active($attempt->student_id ?? null);
                if (! $student) {
                    // Mark attempt as processed to avoid re-queuing; log and exit.
                    DB::table('exam_attempts')->where('id', $attempt->id)->update([
                        'processed_at' => now(),
                        'is_processing' => false,
                        'updated_at' => now(),
                    ]);
                    Log::warning('Skipping grading: student missing or inactive for attempt ' . $attempt->id);
                    return;
                }

                if (
                    $attempt->status === 'completed'
                    || ! empty($attempt->submission_hash)
                    || ! empty($attempt->processed_at)
                ) {
                    return;
                }

                $tempAnswers = DB::table('exam_temp_answers')
                    ->where('exam_attempt_id', $attempt->id)
                    ->lockForUpdate()
                    ->get();
                $totalScore = 0;
                $correctCount = 0;

                foreach ($tempAnswers as $temp) {
                    $question = DB::table('questions')->where('id', $temp->question_id)->first();
                    if (! $question) {
                        continue;
                    }

                    $studentAnswer = $temp->student_answer;
                    $isCorrect = false;
                    $score = 0;

                    $correct = $question->correct_answer ? json_decode($question->correct_answer, true) : null;

                    if (in_array($question->question_type, ['multiple_choice', 'true_false'], true)) {
                        $decodedStudent = json_decode((string) $studentAnswer, true);
                        $decodedStudent = json_last_error() === JSON_ERROR_NONE ? $decodedStudent : $studentAnswer;

                        if ($decodedStudent === $correct || (is_string($decodedStudent) && $decodedStudent == $correct)) {
                            $isCorrect = true;
                            $score = (float) $question->points;
                        }
                    }

                    DB::table('exam_answers')->updateOrInsert(
                        ['exam_attempt_id' => $attempt->id, 'question_id' => $question->id],
                        [
                            'student_answer' => $studentAnswer,
                            'score' => $score,
                            'is_correct' => $isCorrect,
                            'metadata' => json_encode($temp->metadata),
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );

                    if ($isCorrect) {
                        $totalScore += $score;
                        $correctCount++;
                    }
                }

                $submissionHash = sha1(json_encode($tempAnswers->pluck('student_answer')->toArray()));

                DB::table('exam_attempts')->where('id', $attempt->id)->update([
                    'total_score' => $totalScore,
                    'status' => 'completed',
                    'submitted_at' => now(),
                    'processed_at' => now(),
                    'submission_hash' => $submissionHash,
                    'is_processing' => false,
                    'updated_at' => now(),
                ]);

                ExamTempAnswer::where('exam_attempt_id', $attempt->id)->delete();
            });
        } catch (Throwable $e) {
            Log::error('ProcessExamSubmission error for attempt ' . $this->attemptId . ': ' . $e->getMessage());
            throw $e;
        } finally {
            $lockReleasedAt = microtime(true);
            $holdMs = (int)(($lockReleasedAt - $lockAcquiredAt) * 1000);
            try {
                $lock->release();
                Log::info(json_encode([
                    'event' => 'lock_released',
                    'attempt_id' => $this->attemptId,
                    'queue' => $queueName,
                    'lock_acquired_at' => $lockAcquiredAt,
                    'lock_released_at' => $lockReleasedAt,
                    'lock_hold_ms' => $holdMs,
                    'wait_ms' => $waitMs,
                    'memory_mb' => round(memory_get_usage(true)/1048576,2),
                ]));
            } catch (Throwable $e) {
                Log::error(json_encode([
                    'event' => 'lock_forced_release',
                    'attempt_id' => $this->attemptId,
                    'queue' => $queueName,
                    'error' => $e->getMessage(),
                ]));
            }

            $duration = microtime(true) - $start;
            Log::info(json_encode([
                'event' => 'grading_completed',
                'queue' => $queueName,
                'attempt_id' => $this->attemptId,
                'wait_ms' => $waitMs,
                'lock_acquired_at' => $lockAcquiredAt,
                'lock_released_at' => $lockReleasedAt,
                'lock_hold_ms' => $holdMs,
                'processing_duration_ms' => (int)($duration * 1000),
                'retry_count' => $this->attempts(),
                'memory_mb' => round(memory_get_usage(true)/1048576,2),
            ]));

            try { Cache::increment('metrics:cbt:grading_count'); } catch (Throwable $_) {}
            try { Cache::increment('metrics:cbt:grading_duration', (int) max(1, $duration)); } catch (Throwable $_) {}
            Log::info("ProcessExamSubmission attempt {$this->attemptId} completed in {$duration}s");
        }
    }

    // For ShouldBeUnique: unique job per attempt
    public function uniqueId()
    {
        return 'exam_submission_' . $this->attemptId;
    }
}
