<?php

namespace Modules\Installation\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Installation\Services\InstallationService;

class InstallationServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->mergeConfigFrom(module_path('Installation', 'Config/config.php'), 'installation');
        $this->loadMigrationsFrom(module_path('Installation', 'Database/Migrations'));
        $this->loadRoutesFrom(module_path('Installation', 'Routes/web.php'));
        $this->loadViewsFrom(module_path('Installation', 'Resources/views'), 'installation');
    }

    public function register()
    {
        $this->app->singleton(InstallationService::class);
    }
}
