<?php
/**
 * LAYOUT FACADE — Quick access to layout services
 *
 * Usage in Blade:
 * {{ Layout::getNavbarComponent() }}
 * {{ Layout::userHasRole('admin') ? 'Admin' : 'User' }}
 */

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class Layout extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \App\Services\LayoutService::class;
    }
}
