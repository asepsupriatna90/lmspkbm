<?php

namespace Modules\CBT\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\CBT\Models\ExamAttempt;

class ForceSubmitExpired extends Command
{
    protected $signature = 'cbt:force-submit-expired {--minutes=0}';
    protected $description = 'Force submit exam attempts that are expired (server-side timer)';

    public function handle()
    {
        $lock = Cache::lock('cbt_force_submit_lock', 50);
        if (! $lock->get()) {
            $this->info('Another process is running. Exiting.');
            return 0;
        }

        try {
            $this->info('Scanning for expired attempts...');
            $query = ExamAttempt::where('status', 'in_progress');

            $count = 0;
            foreach ($query->cursor() as $attempt) {
                try {
                    if ($attempt->getRemainingTimeSeconds() <= 0) {
                        $attempt->forceTimeout();
                        $count++;
                    }
                } catch (\Throwable $e) {
                    Log::error('ForceSubmitExpired error for attempt ' . $attempt->id . ': ' . $e->getMessage());
                }
            }

            $this->info("Force-submitted {$count} attempts.");
        } finally {
            $lock->release();
        }

        return 0;
    }
}
