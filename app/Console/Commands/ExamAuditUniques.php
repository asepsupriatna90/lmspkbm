<?php
// app/Console/Commands/ExamAuditUniques.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExamAuditUniques extends Command
{
    protected $signature = 'exam:audit-uniques {--json}';
    protected $description = 'Audit duplicate, orphan, stuck, and FK integrity for exam tables';

    public function handle()
    {
        $json = $this->option('json');
        $result = [
            'duplicates' => [],
            'orphans' => [],
            'stuck' => [],
            'invalid_fk' => [],
            'summary' => [],
            'score' => 100,
            'severity' => 'OK',
            'remediation' => [],
        ];
        $exitCode = 0;
        $orphanTemp = 0;
        // 1. Duplicate exam_answers (exam_attempt_id, question_id)
        $dupes = DB::table('exam_answers')
            ->select('exam_attempt_id', 'question_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('exam_attempt_id', 'question_id')
            ->having('cnt', '>', 1)
            ->get();
        if ($dupes->count() > 0) {
            $result['duplicates']['exam_answers'] = $dupes;
            $result['score'] -= 30;
            $result['severity'] = 'P0';
            $result['remediation'][] = 'Hapus/migrasi duplicate exam_answers (exam_attempt_id, question_id) sebelum apply UNIQUE.';
            $exitCode = 2;
        }
        // 2. Duplicate submission_hash in exam_attempts
        $dupHash = DB::table('exam_attempts')
            ->select('submission_hash', DB::raw('COUNT(*) as cnt'))
            ->whereNotNull('submission_hash')
            ->groupBy('submission_hash')
            ->having('cnt', '>', 1)
            ->get();
        if ($dupHash->count() > 0) {
            $result['duplicates']['exam_attempts_submission_hash'] = $dupHash;
            $result['score'] -= 20;
            $result['severity'] = 'P0';
            $result['remediation'][] = 'Pastikan submission_hash unik di exam_attempts.';
            $exitCode = 2;
        }
        // 3. Orphan exam_answers (FK exam_attempt_id)
        $orphanAnswers = DB::table('exam_answers')
            ->leftJoin('exam_attempts', 'exam_answers.exam_attempt_id', '=', 'exam_attempts.id')
            ->whereNull('exam_attempts.id')
            ->count();
        if ($orphanAnswers > 0) {
            $result['orphans']['exam_answers'] = $orphanAnswers;
            $result['score'] -= 10;
            $result['severity'] = 'P1';
            $result['remediation'][] = 'Hapus exam_answers yang orphan (exam_attempt_id tidak valid).';
            $exitCode = max($exitCode, 1);
        }
        // 4. Orphan, duplicate, stale, and index checks for exam_temp_answers
        if (Schema::hasTable('exam_temp_answers')) {
            try {
                // Orphan
                $orphanTemp = DB::table('exam_temp_answers')
                    ->leftJoin('exam_attempts', 'exam_temp_answers.exam_attempt_id', '=', 'exam_attempts.id')
                    ->whereNull('exam_attempts.id')
                    ->count();
                if ($orphanTemp > 0) {
                    $result['orphans']['exam_temp_answers'] = $orphanTemp;
                    $result['score'] -= 5;
                    $result['severity'] = 'P2';
                    $result['remediation'][] = 'Hapus exam_temp_answers yang orphan.';
                    $exitCode = max($exitCode, 1);
                }
                // Duplicate
                $dupeTemp = DB::table('exam_temp_answers')
                    ->select('exam_attempt_id', 'question_id', DB::raw('COUNT(*) as cnt'))
                    ->groupBy('exam_attempt_id', 'question_id')
                    ->having('cnt', '>', 1)
                    ->get();
                if ($dupeTemp->count() > 0) {
                    $result['duplicates']['exam_temp_answers'] = $dupeTemp;
                    $result['score'] -= 10;
                    $result['severity'] = 'P1';
                    $result['remediation'][] = 'Hapus duplicate exam_temp_answers (exam_attempt_id, question_id).';
                    $exitCode = max($exitCode, 1);
                }
                // Stale (older than 24h)
                $staleTemp = DB::table('exam_temp_answers')
                    ->where('updated_at', '<', now()->subHours(24))
                    ->count();
                if ($staleTemp > 0) {
                    $result['orphans']['stale_exam_temp_answers'] = $staleTemp;
                    $result['score'] -= 5;
                    $result['severity'] = 'P2';
                    $result['remediation'][] = 'Bersihkan exam_temp_answers yang stale (>24 jam).';
                    $exitCode = max($exitCode, 1);
                }
                // Index check (MySQL/Postgres/SQLite)
                $driver = DB::getDriverName();
                if ($driver === 'mysql') {
                    $indexes = collect(DB::select(DB::raw("SHOW INDEX FROM exam_temp_answers")))->pluck('Key_name');
                } elseif ($driver === 'pgsql') {
                    $indexes = collect(DB::select(DB::raw("SELECT indexname FROM pg_indexes WHERE tablename = 'exam_temp_answers'")))->pluck('indexname');
                } elseif ($driver === 'sqlite') {
                    $indexes = collect(DB::select("PRAGMA index_list('exam_temp_answers')"))
                        ->map(function ($index) {
                            return is_array($index)
                                ? ($index['name'] ?? null)
                                : ($index->name ?? null);
                        })
                        ->filter()
                        ->values();
                } else {
                    $indexes = collect();
                }
                $validUniqueIndexes = [
                    'exam_temp_answers_attempt_question_unique',
                    'temp_answer_attempt_question_unique',
                ];
                $hasUniqueIndex = collect($validUniqueIndexes)->contains(function ($indexName) use ($indexes) {
                    return $indexes->contains($indexName);
                });

                if (!$hasUniqueIndex) {
                    $result['missing_index'][] = 'exam_temp_answers_attempt_question_unique';
                    $result['score'] -= 5;
                    $result['severity'] = 'P2';
                    $result['remediation'][] = 'Tambahkan UNIQUE index (exam_attempt_id, question_id) di exam_temp_answers.';
                    $exitCode = max($exitCode, 1);
                }
            } catch (\Throwable $e) {
                $result['severity'] = 'P1';
                $result['remediation'][] = 'Error audit exam_temp_answers: ' . $e->getMessage();
            }
        } else {
            $result['severity'] = 'P1';
            $result['remediation'][] = 'Tabel exam_temp_answers belum tersedia.';
        }
        // 5. Stuck is_processing
        $stuck = DB::table('exam_attempts')->where('is_processing', true)->count();
        if ($stuck > 0) {
            $result['stuck']['exam_attempts'] = $stuck;
            $result['score'] -= 10;
            $result['severity'] = 'P1';
            $result['remediation'][] = 'Reset is_processing pada exam_attempts yang stuck.';
            $exitCode = max($exitCode, 1);
        }
        // 6. Invalid FK/null mismatch (exam_answers.question_id)
        $invalidQ = 0;
        if (Schema::hasTable('questions')) {
            $invalidQ = DB::table('exam_answers')
                ->leftJoin('questions', 'exam_answers.question_id', '=', 'questions.id')
                ->whereNull('questions.id')
                ->count();
            if ($invalidQ > 0) {
                $result['invalid_fk']['exam_answers_question_id'] = $invalidQ;
                $result['score'] -= 10;
                $result['severity'] = 'P1';
                $result['remediation'][] = 'Hapus exam_answers dengan question_id tidak valid.';
                $exitCode = max($exitCode, 1);
            }
        } else {
            $result['remediation'][] = 'Tabel questions belum tersedia; skip validasi FK exam_answers.question_id.';
        }
        // 7. Invalid FK/null mismatch (exam_attempts.exam_id)
        $invalidExam = 0;
        if (Schema::hasTable('exams')) {
            $invalidExam = DB::table('exam_attempts')
                ->leftJoin('exams', 'exam_attempts.exam_id', '=', 'exams.id')
                ->whereNull('exams.id')
                ->count();
            if ($invalidExam > 0) {
                $result['invalid_fk']['exam_attempts_exam_id'] = $invalidExam;
                $result['score'] -= 5;
                $result['severity'] = 'P2';
                $result['remediation'][] = 'Hapus exam_attempts dengan exam_id tidak valid.';
                $exitCode = max($exitCode, 1);
            }
        } else {
            $result['remediation'][] = 'Tabel exams belum tersedia; skip validasi FK exam_attempts.exam_id.';
        }
        // Summary
        $result['summary'] = [
            'score' => $result['score'],
            'severity' => $result['severity'],
            'remediation' => $result['remediation'],
        ];
        if ($json) {
            $this->line(json_encode($result, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
        } else {
            $this->table(['Check', 'Count', 'Severity', 'Remediation'], [
                ['Duplicate exam_answers', $dupes->count(), $result['severity'], $result['remediation'][0] ?? '-'],
                ['Duplicate submission_hash', $dupHash->count(), $result['severity'], $result['remediation'][1] ?? '-'],
                ['Orphan exam_answers', $orphanAnswers, $result['severity'], $result['remediation'][2] ?? '-'],
                ['Orphan exam_temp_answers', $orphanTemp, $result['severity'], $result['remediation'][3] ?? '-'],
                ['Stuck is_processing', $stuck, $result['severity'], $result['remediation'][4] ?? '-'],
                ['Invalid question_id', $invalidQ, $result['severity'], $result['remediation'][5] ?? '-'],
                ['Invalid exam_id', $invalidExam, $result['severity'], $result['remediation'][6] ?? '-'],
            ]);
            $this->info('Score: ' . $result['score'] . ' | Severity: ' . $result['severity']);
        }
        return $exitCode;
    }
}
