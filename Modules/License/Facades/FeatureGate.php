<?php

namespace Modules\License\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static bool check(string $feature, $licenseKeyOrModel = null)
 * @method static int|null limit(string $resource, $licenseKeyOrModel = null)
 * @method static bool canAccess(string $feature, $licenseKeyOrModel = null)
 * @method static void enforce(string $resource, $licenseKeyOrModel = null)
 * @method static void downgradeToFree()
 *
 * @see \Modules\License\Services\FeatureGate
 */
class FeatureGate extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'feature_gate';
    }
}
