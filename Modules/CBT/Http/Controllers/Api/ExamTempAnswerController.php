<?php

namespace Modules\CBT\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\CBT\Models\ExamTempAnswer;
use Modules\CBT\Jobs\ProcessExamSubmission;
use Illuminate\Support\Facades\DB;

class ExamTempAnswerController extends Controller
{
    /**
     * Get remaining time (in seconds) for an exam attempt, server-authoritative.
     * Route: GET /cbt/attempts/{attempt}/remaining-time
     */
    public function remainingTime(Request $request, $attemptId)
    {
        $attempt = DB::table('exam_attempts')->where('id', $attemptId)->first();
        if (! $attempt) {
            return response()->json(['ok' => false, 'message' => 'Attempt not found'], 404);
        }
        if ($attempt->student_id != optional($request->user())->id) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized attempt'], 403);
        }
        if (empty($attempt->started_at)) {
            return response()->json(['ok' => false, 'message' => 'Exam not started'], 400);
        }
        $exam = DB::table('exams')->where('id', $attempt->exam_id)->first();
        if (! $exam) {
            return response()->json(['ok' => false, 'message' => 'Exam not found'], 404);
        }
        $duration = (int) ($exam->duration_minutes ?? 60) * 60;
        $startedAt = \Carbon\Carbon::parse($attempt->started_at);
        $now = now();
        $elapsed = $now->diffInSeconds($startedAt, false) < 0 ? 0 : $now->diffInSeconds($startedAt);
        $remaining = max(0, $duration - $elapsed);
        $isExpired = $remaining <= 0;
        return response()->json([
            'ok' => true,
            'remaining_seconds' => $remaining,
            'expired' => $isExpired,
            'server_time' => $now->toIso8601String(),
            'started_at' => $startedAt->toIso8601String(),
            'duration_seconds' => $duration,
        ]);
    }

    public function autosave(Request $request, $attemptId)
    {
        $validator = Validator::make($request->all(), [
            'question_id' => 'required|integer',
            'student_answer' => 'nullable',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['ok' => false, 'errors' => $validator->errors()], 422);
        }

        // basic ownership check
        $attempt = DB::table('exam_attempts')->where('id', $attemptId)->first();

        if (! $attempt) {
            return response()->json(['ok' => false, 'message' => 'Attempt not found'], 404);
        }

        if ($attempt->student_id != optional($request->user())->id) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized attempt'], 403);
        }

        $data = [
            'exam_attempt_id' => $attemptId,
            'question_id' => (int) $request->input('question_id'),
            'student_answer' => is_array($request->input('student_answer')) ? json_encode($request->input('student_answer')) : (string) $request->input('student_answer'),
            'metadata' => $request->input('metadata') ?? null,
            'saved_at' => now(),
        ];

        ExamTempAnswer::updateOrCreate(
            ['exam_attempt_id' => $attemptId, 'question_id' => $data['question_id']],
            $data
        );

        return response()->json(['ok' => true]);
    }

    public function submit(Request $request, $attemptId)
    {
        $shouldDispatch = false;

        $response = DB::transaction(function () use ($request, $attemptId, &$shouldDispatch) {
            $attempt = DB::table('exam_attempts')
                ->where('id', $attemptId)
                ->lockForUpdate()
                ->first();

            if (! $attempt) {
                return response()->json(['ok' => false, 'message' => 'Attempt not found'], 404);
            }

            if ($attempt->student_id != optional($request->user())->id) {
                return response()->json(['ok' => false, 'message' => 'Unauthorized attempt'], 403);
            }

            if (! empty($attempt->processed_at) || ! empty($attempt->submission_hash) || $attempt->status === 'completed') {
                return response()->json(['ok' => false, 'message' => 'Submission already processed'], 409);
            }

            $updated = DB::table('exam_attempts')
                ->where('id', $attemptId)
                ->where(function ($q) {
                    $q->whereNull('is_processing')->orWhere('is_processing', false);
                })
                ->update([
                    'is_processing' => true,
                    'grading_attempts' => DB::raw('COALESCE(grading_attempts, 0) + 1'),
                    'updated_at' => now(),
                ]);

            if (! $updated) {
                return response()->json(['ok' => false, 'message' => 'Submission already processing'], 409);
            }

            $shouldDispatch = true;

            return response()->json(['ok' => true, 'message' => 'Submission queued']);
        });

        if ($shouldDispatch) {
            ProcessExamSubmission::dispatch((int) $attemptId)
                ->onQueue('grading')
                ->afterCommit();
        }

        return $response;
    }
}
