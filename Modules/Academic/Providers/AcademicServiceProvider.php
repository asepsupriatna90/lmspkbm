<?php

namespace Modules\Academic\Providers;

use Illuminate\Support\ServiceProvider;

class AcademicServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Wire Academic services in future phase.
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Academic', 'Resources/views'), 'academic');
        $this->loadMigrationsFrom(module_path('Academic', 'Database/Migrations'));
        // Load the admin routes for Academic module. Scaffold routes were removed.
        $this->loadRoutesFrom(module_path('Academic', 'Routes/admin.php'));
    }
}
