<?php

namespace Modules\CBT\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\CBT\Models\ExamTempAnswer;

class ProcessExamSubmission implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $attemptId;
    public $tries = 5;
    public $backoff = [10, 30, 60];

    public function __construct(int $attemptId)
    {
        $this->attemptId = $attemptId;
    }

    public function handle()
    {
        $lockKey = 'exam_attempt_processing_' . $this->attemptId;

        // Use cache lock (Redis preferred) to prevent concurrent processing
        $lock = Cache::lock($lockKey, 300);

        if (! $lock->get()) {
            // Another worker is processing; requeue with delay
            Log::warning("ProcessExamSubmission: attempt {$this->attemptId} is locked by another worker.");
            return;
        }

        try {
            DB::transaction(function () {
                $attempt = DB::table('exam_attempts')->where('id', $this->attemptId)->first();

                if (! $attempt) {
                    return;
                }

                // Prevent double-processing if already completed
                if ($attempt->status === 'completed' && ! empty($attempt->submission_hash)) {
                    return;
                }

                $tempAnswers = ExamTempAnswer::where('exam_attempt_id', $attempt->id)->get();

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

                if (in_array($question->question_type, ['multiple_choice', 'true_false'])) {
                    $decodedStudent = null;
                    try { $decodedStudent = json_decode($studentAnswer, true); } catch (\Throwable $e) { $decodedStudent = $studentAnswer; }

                    if ($decodedStudent === $correct || (is_string($decodedStudent) && $decodedStudent == $correct)) {
                        $isCorrect = true;
                        $score = (float) $question->points;
                    }
                }

                // Insert or update final exam_answers via DB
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

                // update attempt
                DB::table('exam_attempts')->where('id', $attempt->id)->update([
                    'total_score' => $totalScore,
                    'correct_count' => $correctCount,
                    'status' => 'completed',
                    'finished_at' => now(),
                    'processed_at' => now(),
                    'submission_hash' => sha1(json_encode($tempAnswers->pluck('student_answer')->toArray())),
                    'is_processing' => false,
                    'updated_at' => now(),
                ]);

                // cleanup temp answers
                ExamTempAnswer::where('exam_attempt_id', $attempt->id)->delete();
            });
        } catch (\Throwable $e) {
            Log::error('ProcessExamSubmission error for attempt ' . $this->attemptId . ': ' . $e->getMessage());
            throw $e;
        } finally {
            // release lock
            try { $lock->release(); } catch (\Throwable $_) {}
        }
    }
}
