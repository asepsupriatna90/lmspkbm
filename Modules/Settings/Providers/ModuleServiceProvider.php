<?php

namespace Modules\Settings\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Settings\Services\SettingService;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingService::class, function () {
            return new SettingService();
        });

        $this->mergeConfigFrom(module_path('Settings', 'Config/config.php'), 'settings');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path('Settings', 'Database/Migrations'));
        $this->loadRoutesFrom(module_path('Settings', 'Routes/web.php'));
        $this->loadRoutesFrom(module_path('Settings', 'Routes/api.php'));
        $this->loadViewsFrom(module_path('Settings', 'Resources/views'), 'settings');
    }
}
