<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration {
    public function up()
    {
        // 1. Audit duplicate exam_answers (exam_attempt_id, question_id)
        $duplicates = DB::table('exam_answers')
            ->select('exam_attempt_id', 'question_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('exam_attempt_id', 'question_id')
            ->having('cnt', '>', 1)
            ->get();

        if ($duplicates->count() > 0) {
            // Safe-guard: rather than throwing, attempt to dedupe by keeping the earliest row
            foreach ($duplicates as $dup) {
                $rows = DB::table('exam_answers')
                    ->where('exam_attempt_id', $dup->exam_attempt_id)
                    ->where('question_id', $dup->question_id)
                    ->orderBy('id')
                    ->pluck('id')
                    ->toArray();

                // keep first id, delete the rest
                $keep = array_shift($rows);
                if (!empty($rows)) {
                    DB::table('exam_answers')->whereIn('id', $rows)->delete();
                }
            }

            Log::warning('CBT migration deduped duplicate exam_answers groups', ['count' => $duplicates->count()]);
        }

        // 2. Audit duplicate submission_hash in exam_attempts
        $dupHash = DB::table('exam_attempts')
            ->select('submission_hash', DB::raw('COUNT(*) as cnt'))
            ->whereNotNull('submission_hash')
            ->groupBy('submission_hash')
            ->having('cnt', '>', 1)
            ->get();

        if ($dupHash->count() > 0) {
            // Safe-guard: keep the earliest attempt's submission_hash and nullify duplicates
            foreach ($dupHash as $h) {
                $rows = DB::table('exam_attempts')
                    ->where('submission_hash', $h->submission_hash)
                    ->orderBy('id')
                    ->pluck('id')
                    ->toArray();

                $keep = array_shift($rows);
                if (!empty($rows)) {
                    DB::table('exam_attempts')->whereIn('id', $rows)->update(['submission_hash' => null]);
                }
            }

            Log::warning('CBT migration deduped duplicate submission_hash entries', ['count' => $dupHash->count()]);
        }

        // 3. Add unique constraint to exam_answers
        if (Schema::hasTable('exam_answers')) {
            Schema::table('exam_answers', function (Blueprint $table) {
                $table->unique(['exam_attempt_id', 'question_id'], 'exam_answers_attempt_question_unique');
            });
        }

        // 4. Add unique constraint to exam_attempts
        if (Schema::hasTable('exam_attempts')) {
            Schema::table('exam_attempts', function (Blueprint $table) {
                $table->unique('submission_hash', 'exam_attempts_submission_hash_unique');
            });
        }
    }

    public function down()
    {
        // Rollback unique constraints
        if (Schema::hasTable('exam_answers')) {
            Schema::table('exam_answers', function (Blueprint $table) {
                $table->dropUnique('exam_answers_attempt_question_unique');
            });
        }
        if (Schema::hasTable('exam_attempts')) {
            Schema::table('exam_attempts', function (Blueprint $table) {
                $table->dropUnique('exam_attempts_submission_hash_unique');
            });
        }
    }
};
