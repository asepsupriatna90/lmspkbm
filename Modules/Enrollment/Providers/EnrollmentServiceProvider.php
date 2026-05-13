<?php

namespace Modules\Enrollment\Providers;

use Illuminate\Support\ServiceProvider;

class EnrollmentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // TODO: Wire Enrollment services in future phase.
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Enrollment', 'Resources/views'), 'enrollment');
        $this->loadMigrationsFrom(module_path('Enrollment', 'Database/Migrations'));
    }
}
