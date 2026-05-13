<?php

namespace Modules\CMS\Providers;

use Illuminate\Support\ServiceProvider;

class CMSServiceProvider extends ServiceProvider
{
    /**
     * Register CMS module services
     */
    public function register(): void
    {
        // TODO: Wire CMS services in future phases
    }

    /**
     * Boot CMS module
     */
    public function boot(): void
    {
        // Load views from CMS module
        $this->loadViewsFrom(module_path('CMS', 'Resources/views'), 'cms');

        // Load migrations from CMS module
        $this->loadMigrationsFrom(module_path('CMS', 'Database/Migrations'));

        // Load CMS public/admin routes
        $this->loadRoutesFrom(module_path('CMS', 'Routes/web.php'));
        $this->loadRoutesFrom(module_path('CMS', 'Routes/scaffold.php'));
    }
}
