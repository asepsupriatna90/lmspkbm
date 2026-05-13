<?php

namespace Modules\Assessment\Providers;

use Illuminate\Support\ServiceProvider;

class AssessmentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Wire Assessment services in future phase.
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Assessment', 'Resources/views'), 'assessment');
        $this->loadMigrationsFrom(module_path('Assessment', 'Database/Migrations'));
    }
}
