<?php
use App\Services\RouteAliasService;
use Illuminate\Support\Facades\Route;

if (!function_exists('safe_route')) {
    /**
     * Resolve route name safely: if route exists, return route(); otherwise try to resolve alias
     */
    function safe_route(string $name, array $params = [], $absolute = true)
    {
        if (Route::has($name)) {
            return route($name, $params, $absolute);
        }

        // Check config mode
        $mode = config('route_alias.mode', 'on');
        if ($mode === 'off') {
            // Failfast: return null (no placeholder href)
            return null;
        }

        $resolved = RouteAliasService::resolve($name);
        if ($resolved && Route::has($resolved)) {
            if ($mode === 'log') {
                \Illuminate\Support\Facades\Log::warning("Route alias used: {$name} -> {$resolved}");
            }
            return route($resolved, $params, $absolute);
        }

        return null;
    }
}

if (! function_exists('fake')) {
    /**
     * Return a Faker generator instance for factories and tests.
     */
    function fake(string $locale = null)
    {
        static $fakerInstances = [];

        $locale = $locale ?: config('app.faker_locale', 'en_US');

        if (! isset($fakerInstances[$locale])) {
            $fakerInstances[$locale] = \Faker\Factory::create($locale);
        }

        return $fakerInstances[$locale];
    }
}
