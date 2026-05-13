<?php

namespace Modules\Reporting\Providers;

use Illuminate\Support\ServiceProvider;

class ReportingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Wire Reporting services in future phase.
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Reporting', 'Resources/views'), 'reporting');
        $this->loadMigrationsFrom(module_path('Reporting', 'Database/Migrations'));
        $this->loadRoutesFrom(module_path('Reporting', 'Routes/scaffold.php'));
    }
}
