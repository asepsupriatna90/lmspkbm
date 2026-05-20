<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \Modules\CBT\Console\Commands\ForceSubmitExpired::class,
    ];

    protected $schedules = [
        //
    ];

    protected function schedule(\Illuminate\Console\Scheduling\Schedule $schedule)
    {
        // Schedule force submit of expired CBT attempts every minute
        $schedule->command('cbt:force-submit-expired')->everyMinute()->withoutOverlapping();
        // Schedule stale recovery for CBT attempts every 5 minutes
        $schedule->command('cbt:recover-stale --minutes=10')->everyFiveMinutes();
        // Schedule CBT temp answer cleanup every 30 minutes
        $schedule->command('cbt:cleanup-temp-answers')->everyThirtyMinutes();
    }

    protected function commands()
    {
        $this->load(app_path('Console/Commands'));

        require base_path('routes/console.php');
    }
}
