<?php

namespace Modules\UserManagement\Providers;

use Illuminate\Support\ServiceProvider;

class UserManagementServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register UserManagement services and repositories.
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path('UserManagement', 'Database/Migrations'));
        $this->loadRoutesFrom(module_path('UserManagement', 'Routes/scaffold.php'));
    }
}
