<?php

namespace Modules\LMS\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\LMS\Models\Quiz;
use Modules\LMS\Models\QuizAttempt;
use Modules\LMS\Services\LearningService;

class QuizController extends Controller
{
    protected $learningService;

    public function __construct(LearningService $learningService)
    {
        $this->learningService = $learningService;
    }

    public function submit(Request $request, $id)
    {
        $user = $request->user();
        $quiz = Quiz::findOrFail($id);

        $answers = $request->input('answers', []);

        // Attempt to auto-grade using quiz metadata.questions if present
        $score = null;
        $passed = false;

        $meta = $quiz->metadata ? (is_array($quiz->metadata) ? $quiz->metadata : json_decode($quiz->metadata, true)) : [];
        $questions = $meta['questions'] ?? [];

        if (!empty($questions)) {
            $total = count($questions);
            $correct = 0;
            foreach ($questions as $q) {
                $qid = $q['id'] ?? null;
                $correctAnswer = $q['correct'] ?? ($q['correct_answer'] ?? null);
                if ($qid !== null && isset($answers[$qid])) {
                    $given = $answers[$qid];
                    if ($given == $correctAnswer) {
                        $correct++;
                    }
                }
            }

            $score = $total ? intval(($correct / $total) * 100) : 0;
            $passed = $score >= ($quiz->passing_score ?? 70);
        }

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'siswa_id' => $user->id,
            'answers' => $answers,
            'score' => $score,
            'passed' => $passed,
            'attempted_at' => now(),
        ]);

        // Mark progress if quiz is part of module
        if ($quiz->module) {
            if ($score !== null && $passed) {
                $this->learningService->markProgress($user, $quiz->module, 'completed', ['score' => $score]);
            }
        }

        return response()->json(['score' => $score, 'passed' => $passed, 'attempt_id' => $attempt->id]);
    }
}
