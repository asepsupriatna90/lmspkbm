<?php
// app/Console/Commands/CbtCleanupTempAnswers.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class CbtCleanupTempAnswers extends Command
{
    protected $signature = 'cbt:cleanup-temp-answers {--dry-run} {--attempt_id=} {--hours=12}';
    protected $description = 'Cleanup orphan and stale exam_temp_answers (orphan, older than X hours, or by attempt_id)';

    public function handle()
    {
        if (!Schema::hasTable('exam_temp_answers')) {
            $this->warn('Table exam_temp_answers does not exist.');
            return 0;
        }
        $dry = $this->option('dry-run');
        $attemptId = $this->option('attempt_id');
        $hours = (int) $this->option('hours') ?: 12;
        $now = Carbon::now();
        $cutoff = $now->copy()->subHours($hours);
        $total = 0;
        $deleted = 0;
        // Orphan
        $orphans = DB::table('exam_temp_answers')
            ->leftJoin('exam_attempts', 'exam_temp_answers.exam_attempt_id', '=', 'exam_attempts.id')
            ->whereNull('exam_attempts.id')
            ->select('exam_temp_answers.id')
            ->pluck('id');
        $total += $orphans->count();
        if (!$dry && $orphans->count() > 0) {
            DB::table('exam_temp_answers')->whereIn('id', $orphans)->delete();
            $deleted += $orphans->count();
        }
        // Stale
        $stale = DB::table('exam_temp_answers')
            ->where('updated_at', '<', $cutoff)
            ->select('id')
            ->pluck('id');
        $total += $stale->count();
        if (!$dry && $stale->count() > 0) {
            DB::table('exam_temp_answers')->whereIn('id', $stale)->delete();
            $deleted += $stale->count();
        }
        // By attempt_id
        if ($attemptId) {
            $byAttempt = DB::table('exam_temp_answers')->where('exam_attempt_id', $attemptId)->pluck('id');
            $total += $byAttempt->count();
            if (!$dry && $byAttempt->count() > 0) {
                DB::table('exam_temp_answers')->whereIn('id', $byAttempt)->delete();
                $deleted += $byAttempt->count();
            }
        }
        $this->info("Exam temp answers cleanup: total candidates=$total, deleted=$deleted, dry_run=" . ($dry ? 'yes' : 'no'));
        return 0;
    }
}
