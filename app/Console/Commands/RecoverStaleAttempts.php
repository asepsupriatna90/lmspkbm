<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\CBT\Jobs\ProcessExamSubmission;

class RecoverStaleAttempts extends Command
{
    protected $signature = 'cbt:recover-stale {--minutes=10} {--requeue}';
    protected $description = 'Recover stale exam_attempts where is_processing=true and processed_at IS NULL older than X minutes';

    public function handle()
    {
        $minutes = (int) $this->option('minutes');
        $requeue = (bool) $this->option('requeue');

        $threshold = now()->subMinutes($minutes);

        $stale = DB::table('exam_attempts')
            ->where('is_processing', true)
            ->whereNull('processed_at')
            ->where('updated_at', '<', $threshold)
            ->get();

        $this->info('Found ' . $stale->count() . ' stale attempts');

        foreach ($stale as $row) {
            Log::warning('Recovering stale attempt ' . $row->id);
            DB::table('exam_attempts')->where('id', $row->id)->update(['is_processing' => false, 'updated_at' => now()]);
            if ($requeue) {
                ProcessExamSubmission::dispatch((int) $row->id)->onQueue('grading');
                $this->info('Requeued attempt ' . $row->id);
            }
        }

        return 0;
    }
}
