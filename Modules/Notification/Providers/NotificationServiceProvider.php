<?php

namespace Modules\Notification\Providers;

use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Wire Notification services in future phase.
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Notification', 'Resources/views'), 'notification');
        $this->loadMigrationsFrom(module_path('Notification', 'Database/Migrations'));
    }
}
