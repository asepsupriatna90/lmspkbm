<?php

namespace Modules\License\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Modules\License\Entities\License;

class LicenseService
{
    protected $validator;

    protected $featureGate;

    public function __construct(LicenseValidator $validator, FeatureGate $featureGate)
    {
        $this->validator = $validator;
        $this->featureGate = $featureGate;
    }

    public function validateCurrent(?Request $request = null): array
    {
        $license = $this->currentLicense($request);

        if (! $license) {
            return $this->validateFromCache($request);
        }

        $result = $this->validator->validate($license);

        if (! $result['valid']) {
            return $result;
        }

        if (! $this->isDomainAllowed($license, $request)) {
            return ['valid' => false, 'reason' => 'domain_mismatch', 'license' => $license];
        }

        if ($this->installationServiceAvailable() && ! $this->isLicenseBoundToInstallation($license)) {
            return ['valid' => false, 'reason' => 'installation_mismatch', 'license' => $license];
        }

        $this->cacheLicense($license);

        // Update highest_known_timestamp to prevent time-travel issues
        try {
            $now = now();

            if (empty($license->highest_known_timestamp) || $now->greaterThan($license->highest_known_timestamp)) {
                $license->update(['highest_known_timestamp' => $now, 'last_verified_at' => $now]);
            }
        } catch (\Throwable $e) {
            // swallow update errors; validation already succeeded
        }

        return $result;
    }

    public function allowsFeature(string $feature, ?Request $request = null): bool
    {
        $validation = $this->validateCurrent($request);

        if (! $validation['valid'] || empty($validation['license'])) {
            return false;
        }

        return $this->featureGate->check($feature, $validation['license']);
    }

    public function currentLicense(?Request $request = null): ?License
    {
        $licenseKey = config('license.license_key') ?: config('app.license_key');

        if (! empty($licenseKey)) {
            return License::with('plan')->where('license_key', $licenseKey)->first();
        }

        $host = $this->requestHost($request);

        $query = License::with('plan')->where('status', 'active');

        if ($host !== null) {
            $query->where(function ($builder) use ($host) {
                $builder->where('domain', $host)
                    ->orWhere('domain', 'www.' . $host)
                    ->orWhere('domain', preg_replace('/^www\./', '', $host));
            });
        }

        $license = $query->latest('id')->first();

        if (! $license) {
            return $this->licenseFromCache($request);
        }

        return $license;
    }

    protected function isDomainAllowed(License $license, ?Request $request = null): bool
    {
        $licensedDomain = $this->normalizeDomain((string) ($license->domain ?? ''));

        if ($licensedDomain === '') {
            return true;
        }

        $requestHost = $this->requestHost($request);

        if ($requestHost === null) {
            return true;
        }

        return $this->normalizeDomain($requestHost) === $licensedDomain;
    }

    protected function installationServiceAvailable(): bool
    {
        return app()->bound(\Modules\Installation\Services\InstallationService::class);
    }

    protected function isLicenseBoundToInstallation(License $license): bool
    {
        if (! $this->installationServiceAvailable()) {
            return true;
        }

        $installation = app(\Modules\Installation\Services\InstallationService::class)->currentInstallation();

        if (! $installation) {
            return true;
        }

        return $this->normalizeDomain((string) $license->domain) === $this->normalizeDomain((string) $installation->domain);
    }

    protected function requestHost(?Request $request = null): ?string
    {
        if ($request) {
            return $request->getHost();
        }

        $appUrlHost = parse_url((string) config('app.url'), PHP_URL_HOST);

        return is_string($appUrlHost) ? $appUrlHost : null;
    }

    protected function normalizeDomain(string $domain): string
    {
        $domain = trim(strtolower($domain));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = preg_replace('#/.*$#', '', $domain);
        $domain = preg_replace('/^www\./', '', $domain);

        return (string) $domain;
    }

    protected function cacheLicense(License $license): void
    {
        $minutes = (int) config('license.cache_minutes', 60);
        $key = $this->cacheKey($license);

        Cache::put($key, [
            'license_key' => $license->license_key,
            'domain' => $license->domain,
            'plan_id' => $license->plan_id,
            'status' => $license->status,
            'expires_at' => $license->expires_at?->toISOString(),
            'license_path' => $license->license_path,
        ], $minutes);

        $license->update([
            'offline_cache_expires_at' => now()->addMinutes($minutes),
        ]);
    }

    protected function validateFromCache(?Request $request = null): array
    {
        $license = $this->licenseFromCache($request);

        if (! $license) {
            return ['valid' => false, 'reason' => 'not_found', 'license' => null];
        }

        if (! $license instanceof License) {
            return ['valid' => false, 'reason' => 'cache_invalid', 'license' => null];
        }

        $result = $this->validator->validate($license);

        if (! $result['valid']) {
            return $result;
        }

        if (! $this->isDomainAllowed($license, $request)) {
            return ['valid' => false, 'reason' => 'domain_mismatch', 'license' => $license];
        }

        if ($this->installationServiceAvailable() && ! $this->isLicenseBoundToInstallation($license)) {
            return ['valid' => false, 'reason' => 'installation_mismatch', 'license' => $license];
        }

        return $result;
    }

    protected function licenseFromCache(?Request $request = null)
    {
        $host = $this->requestHost($request);

        if (! $host) {
            return null;
        }

        $key = 'license_cache_' . $this->normalizeDomain($host);
        $data = Cache::get($key);

        if (! is_array($data) || empty($data['license_key'])) {
            return null;
        }

        return License::with('plan')->where('license_key', $data['license_key'])->first();
    }

    protected function cacheKey(License $license): string
    {
        return 'license_cache_' . $this->normalizeDomain($license->domain ?? $license->license_key);
    }
}
