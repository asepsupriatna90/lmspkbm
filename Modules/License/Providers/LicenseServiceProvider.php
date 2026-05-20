<?php

namespace Modules\License\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\License\Services\FeatureGate;
use Modules\License\Services\LicenseService;
use Modules\License\Services\LicenseValidator;

class LicenseServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->mergeConfigFrom(module_path('License', 'Config/config.php'), 'license');
        $this->loadMigrationsFrom(module_path('License', 'Database/Migrations'));
        $this->loadRoutesFrom(module_path('License', 'Routes/web.php'));
    }

    public function register()
    {
        $this->app->singleton(LicenseValidator::class);
        $this->app->singleton(FeatureGate::class);
        $this->app->singleton(LicenseService::class);
        
        // Register binding untuk Facade accessor
        $this->app->singleton('feature_gate', function ($app) {
            return $app->make(FeatureGate::class);
        });
    }
}
