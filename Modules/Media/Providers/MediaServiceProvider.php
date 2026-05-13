<?php

namespace Modules\Media\Providers;

use Illuminate\Support\ServiceProvider;

class MediaServiceProvider extends ServiceProvider
{
    /**
     * Register Media module services
     */
    public function register(): void
    {
        // TODO: Wire Media services in future phases
    }

    /**
     * Boot Media module
     */
    public function boot(): void
    {
        // Load views from Media module
        $this->loadViewsFrom(module_path('Media', 'Resources/views'), 'media');

        // Load migrations from Media module
        $this->loadMigrationsFrom(module_path('Media', 'Database/Migrations'));
    }
}
