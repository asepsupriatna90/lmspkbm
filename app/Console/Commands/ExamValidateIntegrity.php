<?php
// app/Console/Commands/ExamValidateIntegrity.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExamValidateIntegrity extends Command
{
    protected $signature = 'exam:validate-integrity {--json}';
    protected $description = 'Full integrity validation for exam system (CI/CD/Production)';

    public function handle()
    {
        $json = $this->option('json');
        $result = [
            'duplicate_grading' => 0,
            'orphan_temp_answers' => 0,
            'stuck_is_processing' => 0,
            'failed_jobs' => 0,
            'lock_leak' => 0,
            'summary' => [],
            'score' => 100,
            'severity' => 'OK',
            'remediation' => [],
        ];
        $exitCode = 0;
        $orphanTemp = 0;
        // 1. Duplicate grading (should be 0)
        $dupeGrading = DB::table('exam_answers')
            ->select('exam_attempt_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('exam_attempt_id')
            ->having('cnt', '>', DB::raw('COUNT(DISTINCT question_id)'))
            ->get();
        if ($dupeGrading->count() > 0) {
            $result['duplicate_grading'] = $dupeGrading->count();
            $result['score'] -= 30;
            $result['severity'] = 'P0';
            $result['remediation'][] = 'Perbaiki duplicate grading di exam_answers.';
            $exitCode = 2;
        }
        // 2. Orphan, duplicate, stale for exam_temp_answers
        if (Schema::hasTable('exam_temp_answers')) {
            try {
                $orphanTemp = DB::table('exam_temp_answers')
                    ->leftJoin('exam_attempts', 'exam_temp_answers.exam_attempt_id', '=', 'exam_attempts.id')
                    ->whereNull('exam_attempts.id')
                    ->count();
                if ($orphanTemp > 0) {
                    $result['orphan_temp_answers'] = $orphanTemp;
                    $result['score'] -= 10;
                    $result['severity'] = 'P1';
                    $result['remediation'][] = 'Hapus exam_temp_answers orphan.';
                    $exitCode = max($exitCode, 1);
                }
                // Duplicate temp answers
                $dupeTemp = DB::table('exam_temp_answers')
                    ->select('exam_attempt_id', 'question_id', DB::raw('COUNT(*) as cnt'))
                    ->groupBy('exam_attempt_id', 'question_id')
                    ->having('cnt', '>', 1)
                    ->get();
                if ($dupeTemp->count() > 0) {
                    $result['duplicate_temp_answers'] = $dupeTemp->count();
                    $result['score'] -= 10;
                    $result['severity'] = 'P1';
                    $result['remediation'][] = 'Hapus duplicate exam_temp_answers (exam_attempt_id, question_id).';
                    $exitCode = max($exitCode, 1);
                }
                // Stale temp answers (older than 24h)
                $staleTemp = DB::table('exam_temp_answers')
                    ->where('updated_at', '<', now()->subHours(24))
                    ->count();
                if ($staleTemp > 0) {
                    $result['stale_temp_answers'] = $staleTemp;
                    $result['score'] -= 5;
                    $result['severity'] = 'P2';
                    $result['remediation'][] = 'Bersihkan exam_temp_answers yang stale (>24 jam).';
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
        // 3. Stuck is_processing
        $stuck = DB::table('exam_attempts')->where('is_processing', true)->count();
        if ($stuck > 0) {
            $result['stuck_is_processing'] = $stuck;
            $result['score'] -= 10;
            $result['severity'] = 'P1';
            $result['remediation'][] = 'Reset is_processing pada exam_attempts.';
            $exitCode = max($exitCode, 1);
        }
        // 4. Failed jobs threshold
        $failedJobs = DB::table('failed_jobs')->count();
        if ($failedJobs > 10) {
            $result['failed_jobs'] = $failedJobs;
            $result['score'] -= 20;
            $result['severity'] = 'P0';
            $result['remediation'][] = 'Investigasi dan bersihkan failed_jobs.';
            $exitCode = max($exitCode, 2);
        }
        // 5. Lock leak (is_processing true but no job running)
        $lockLeak = DB::table('exam_attempts')->where('is_processing', true)->whereNull('processed_at')->count();
        if ($lockLeak > 0) {
            $result['lock_leak'] = $lockLeak;
            $result['score'] -= 20;
            $result['severity'] = 'P0';
            $result['remediation'][] = 'Audit lock leak pada exam_attempts.';
            $exitCode = max($exitCode, 2);
        }
        $result['summary'] = [
            'score' => $result['score'],
            'severity' => $result['severity'],
            'remediation' => $result['remediation'],
        ];
        if ($json) {
            $this->line(json_encode($result, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
        } else {
            $this->table(['Check', 'Count', 'Severity', 'Remediation'], [
                ['Duplicate grading', $dupeGrading->count(), $result['severity'], $result['remediation'][0] ?? '-'],
                ['Orphan temp answers', $orphanTemp, $result['severity'], $result['remediation'][1] ?? '-'],
                ['Stuck is_processing', $stuck, $result['severity'], $result['remediation'][2] ?? '-'],
                ['Failed jobs', $failedJobs, $result['severity'], $result['remediation'][3] ?? '-'],
                ['Lock leak', $lockLeak, $result['severity'], $result['remediation'][4] ?? '-'],
            ]);
            $this->info('Score: ' . $result['score'] . ' | Severity: ' . $result['severity']);
        }
        return $exitCode;
    }
}
