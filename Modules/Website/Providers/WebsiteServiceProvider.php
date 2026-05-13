<?php

namespace Modules\Website\Providers;

use Illuminate\Support\ServiceProvider;

class WebsiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Website module services can be registered here in the future.
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Website', 'Resources/views'), 'website');
    }
}
