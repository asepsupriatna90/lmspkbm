<?php
/**
 * NAVIGATION FACADE — Quick access to navigation services
 *
 * Usage in Blade:
 * $menu = Navigation::getMenuForRole('admin');
 * Navigation::isRouteActive('admin.dashboard');
 */

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class Navigation extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \App\Services\NavigationService::class;
    }
}
