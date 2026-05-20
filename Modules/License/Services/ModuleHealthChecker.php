<?php

namespace Modules\License\Services;

use Illuminate\Support\Facades\Route;

class ModuleHealthChecker
{
    public function report(): array
    {
        $modules = ['License', 'Subscription', 'Billing'];

        return [
            'enabled_modules' => $this->enabledModules($modules),
            'provider_registration' => $this->providerRegistration($modules),
            'module_health' => $this->moduleHealth($modules),
            'unresolved_dependencies' => $this->unresolvedDependencies($modules),
        ];
    }

    protected function enabledModules(array $modules): array
    {
        $statuses = $this->moduleStatuses();
        $result = [];

        foreach ($modules as $module) {
            $result[$module] = (bool) ($statuses[$module] ?? false);
        }

        return $result;
    }

    protected function providerRegistration(array $modules): array
    {
        $loadedProviders = app()->getLoadedProviders();
        $result = [];

        foreach ($modules as $module) {
            $provider = sprintf('Modules\\%s\\Providers\\%sServiceProvider', $module, $module);
            $result[$module] = [
                'provider' => $provider,
                'loaded' => array_key_exists($provider, $loadedProviders),
            ];
        }

        return $result;
    }

    protected function moduleHealth(array $modules): array
    {
        $result = [];

        foreach ($modules as $module) {
            $basePath = module_path($module);
            $configKey = strtolower($module);
            $routeName = strtolower($module) . '.health';

            $result[$module] = [
                'module_json' => is_file($basePath . DIRECTORY_SEPARATOR . 'module.json'),
                'config_loaded' => config()->has($configKey),
                'migration_available' => count(glob($basePath . DIRECTORY_SEPARATOR . 'Database' . DIRECTORY_SEPARATOR . 'Migrations' . DIRECTORY_SEPARATOR . '*.php') ?: []) > 0,
                'route_registered' => Route::has($routeName),
            ];
        }

        return $result;
    }

    protected function unresolvedDependencies(array $modules): array
    {
        $issues = [];

        foreach ($modules as $module) {
            $moduleIssues = [];
            $basePath = module_path($module);
            $provider = sprintf('Modules\\%s\\Providers\\%sServiceProvider', $module, $module);

            foreach (['module.json', 'Providers', 'Config', 'Database', 'Entities', 'Routes'] as $required) {
                if (! file_exists($basePath . DIRECTORY_SEPARATOR . $required)) {
                    $moduleIssues[] = $required;
                }
            }

            if (! class_exists($provider)) {
                $moduleIssues[] = 'provider_class';
            }

            if (! config()->has(strtolower($module))) {
                $moduleIssues[] = 'config_binding';
            }

            if (! Route::has(strtolower($module) . '.health')) {
                $moduleIssues[] = 'route_registration';
            }

            if ($moduleIssues) {
                $issues[$module] = array_values(array_unique($moduleIssues));
            }
        }

        return $issues;
    }

    protected function moduleStatuses(): array
    {
        $path = base_path('modules_statuses.json');

        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode(file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }
}