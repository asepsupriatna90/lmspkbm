<?php

namespace Modules\Core\Providers;

use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Wire Core services in future phase.
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Core', 'Resources/views'), 'core');
        $this->loadMigrationsFrom(module_path('Core', 'Database/Migrations'));
    }
}

