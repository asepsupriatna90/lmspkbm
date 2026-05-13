<?php

namespace Modules\Settings\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Settings\Services\SettingService;
use Modules\Settings\Services\BackupService;
use Modules\Settings\Services\PermissionService;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingService::class, function ($app) {
            return new SettingService();
        });

        $this->app->singleton(BackupService::class, function ($app) {
            return new BackupService();
        });

        $this->app->singleton(PermissionService::class, function ($app) {
            return new PermissionService();
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path('Settings', 'Database/Migrations'));

        // Load routes and views for the module
        $this->loadRoutesFrom(module_path('Settings', 'Routes/web.php'));
        $this->loadRoutesFrom(module_path('Settings', 'Routes/scaffold.php'));
        $this->loadViewsFrom(module_path('Settings', 'Resources/views'), 'settings');
    }
}
