<?php

namespace Modules\Settings\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Settings\Services\SettingService;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingService::class, function ($app) {
            return new SettingService();
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path('Settings', 'Database/Migrations'));

        // Load routes and views for the module
        $this->loadRoutesFrom(module_path('Settings', 'Routes/web.php'));
        // Scaffold routes removed during cleanup.
        $this->loadViewsFrom(module_path('Settings', 'Resources/views'), 'settings');
    }
}
