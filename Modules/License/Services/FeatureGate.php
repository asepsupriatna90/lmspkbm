<?php

namespace Modules\License\Services;

use Modules\License\Entities\License;

class FeatureGate
{
    protected $validator;

    public function __construct(LicenseValidator $validator)
    {
        $this->validator = $validator;
    }

    public function check(string $feature, $licenseKeyOrModel = null): bool
    {
        $license = $this->resolveLicense($licenseKeyOrModel);

        if (! $license) {
            return false;
        }

        $normalizedFeature = strtolower($feature);

        $booleanFeatureMap = [
            'cbt' => 'has_cbt',
            'has_cbt' => 'has_cbt',
            'lms' => 'has_lms',
            'has_lms' => 'has_lms',
            'certificate' => 'has_certificate',
            'has_certificate' => 'has_certificate',
            'reporting' => 'has_reporting',
            'has_reporting' => 'has_reporting',
            'api' => 'has_api',
            'has_api' => 'has_api',
            'branding_removable' => 'branding_removable',
        ];

        if (isset($booleanFeatureMap[$normalizedFeature])) {
            return (bool) data_get($license, 'plan.' . $booleanFeatureMap[$normalizedFeature], false);
        }

        $features = (array) data_get($license, 'plan.features', []);

        return in_array($normalizedFeature, array_map('strtolower', $features), true);
    }

    public function limit(string $resource, $licenseKeyOrModel = null)
    {
        $license = $this->resolveLicense($licenseKeyOrModel);
        $freeLimits = (array) config('license.free_limits', []);
        $resourceKey = strtolower($resource);

        if (str_starts_with($resourceKey, 'max_')) {
            $resourceKey = substr($resourceKey, 4);
        }

        if (! $license) {
            return $freeLimits[$resourceKey] ?? null;
        }

        $key = str_starts_with($resource, 'max_') ? $resource : 'max_' . $resource;
        $limit = data_get($license->plan, $key);

        if ($limit === null && str_starts_with($key, 'max_')) {
            $limit = data_get($license->plan, substr($key, 4));
        }

        if ($limit === null) {
            $limit = data_get($license->plan, 'features.max_' . $resourceKey);
        }
        return $limit ?? ($freeLimits[$resourceKey] ?? null);
    }

    public function enforce(string $resource, int $currentValue, $licenseKeyOrModel = null): bool
    {
        $limit = $this->limit($resource, $licenseKeyOrModel);

        if ($limit === null) {
            return true;
        }

        return $currentValue <= (int) $limit;
    }

    protected function resolveLicense($licenseKeyOrModel = null): ?License
    {
        if ($licenseKeyOrModel instanceof License) {
            return $licenseKeyOrModel->loadMissing('plan');
        }

        if (! empty($licenseKeyOrModel)) {
            return License::with('plan')->where('license_key', $licenseKeyOrModel)->first();
        }

        return License::with('plan')
            ->where('status', 'active')
            ->latest('id')
            ->first();
    }
}