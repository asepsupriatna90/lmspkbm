<?php

namespace Modules\LMS\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Modules\LMS\Models\Assignment;
use Modules\LMS\Models\LearningModule;
use Modules\LMS\Models\Material;
use Modules\LMS\Policies\AssignmentPolicy;
use Modules\LMS\Policies\LearningModulePolicy;
use Modules\LMS\Policies\MaterialPolicy;

class LMSServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        Gate::policy(LearningModule::class, LearningModulePolicy::class);
        Gate::policy(Material::class, MaterialPolicy::class);
        Gate::policy(Assignment::class, AssignmentPolicy::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(module_path('LMS', 'Resources/views'), 'lms');
        $this->loadMigrationsFrom(module_path('LMS', 'Database/Migrations'));
        // Scaffold routes removed; module routes will be added when implementing Phase 4.
    }
}
