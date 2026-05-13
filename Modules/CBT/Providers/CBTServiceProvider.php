<?php

namespace Modules\CBT\Providers;

use Illuminate\Support\ServiceProvider;

class CBTServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Wire CBT services in future phase.
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('CBT', 'Resources/views'), 'cbt');
        $this->loadMigrationsFrom(module_path('CBT', 'Database/Migrations'));
        // Scaffold routes removed and archived; no module routes to load currently.
    }
}
