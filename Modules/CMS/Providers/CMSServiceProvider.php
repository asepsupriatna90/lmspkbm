<?php

namespace Modules\CMS\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class CMSServiceProvider extends ServiceProvider
{
    /**
     * Register CMS module services
     */
    public function register(): void
    {
        // Register middleware
        Route::aliasMiddleware('cms.features', \Modules\CMS\Http\Middleware\EnforceCMSFeatures::class);
    }

    /**
     * Boot CMS module
     */
    public function boot(): void
    {
        // Load views from CMS module
        $this->loadViewsFrom(module_path('CMS', 'Resources/views'), 'cms');

        // Load migrations from CMS module
        $this->loadMigrationsFrom(module_path('CMS', 'Database/Migrations'));

        // Load CMS public routes only.
        // Admin routes for CMS are centralized in routes/admin.php to avoid duplicate registration.
        $this->loadRoutesFrom(module_path('CMS', 'Routes/web.php'));

        // Register view composer for branding enforcement
        View::composer('*', function ($view) {
            $featureGate = app(\Modules\License\Services\FeatureGate::class);
            $view->with('force_branding', ! $featureGate->check('branding_removable'));
        });
    }
}
