<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Modules\License\Facades\FeatureGate;
use App\Services\LayoutService;
use App\Auth\EloquentActiveUserProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Notifications\Events\NotificationSending;
use Modules\Core\Entities\User as CoreUser;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // LayoutService singleton binding for Facade
        $this->app->singleton('layout', function () {
            return new \App\Services\LayoutService();
        });
    }

    public function boot()
    {
        // Blade helper for feature gating in views
        Blade::if('featureGate', function ($feature) {
            return FeatureGate::check($feature);
        });

        // Register custom user provider that enforces active users and respects SoftDeletes.
        Auth::provider('eloquent_active', function ($app, array $config) {
            return new EloquentActiveUserProvider($app['hash'], $config['model']);
        });

        // Authorization gate for System Update management (admin-only)
        // Delegate to `SystemUpdatePolicy::manage` for centralized logic.
        Gate::define('manageSystemUpdate', function ($user) {
            $policy = app(\Modules\SystemUpdate\Policies\SystemUpdatePolicy::class);
            return $policy->manage($user);
        });

        // Prevent sending notifications to soft-deleted users globally.
        Event::listen(NotificationSending::class, function (NotificationSending $event) {
            if ($event->notifiable instanceof CoreUser && method_exists($event->notifiable, 'trashed') && $event->notifiable->trashed()) {
                return false; // cancel sending
            }
        });
    }
}
