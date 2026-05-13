<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        //
    ];

    protected $schedules = [
        //
    ];

    protected function schedule(\Illuminate\Console\Scheduling\Schedule $schedule)
    {
        // TODO: Add scheduled tasks in future phase.
    }

    protected function commands()
    {
        $this->load(app_path('Console/Commands'));

        require base_path('routes/console.php');
    }
}
