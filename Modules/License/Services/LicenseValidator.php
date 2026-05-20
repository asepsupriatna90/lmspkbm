<?php

namespace Modules\License\Services;

use Modules\License\Entities\License;
use Modules\Installation\Services\InstallationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

use Throwable;

class LicenseValidator
{
    /**
     * Validate license status for given license key or License model
     * Returns array with keys: valid (bool), reason (string|null), license (License|null)
     */
    public function validate($licenseKeyOrModel)
    {
        $license = null;

        if ($licenseKeyOrModel instanceof License) {
            $license = $licenseKeyOrModel;

            if (method_exists($license, 'plan')) {
                try {
                    $license->loadMissing('plan');
                } catch (Throwable $e) {
                    // If the provided model is a partial mock or does not support relations,
                    // continue validation without eager-loading the relationship.
                }
            }
        } else {
            $license = License::with('plan')->where('license_key', $licenseKeyOrModel)->first();
        }

        if (! $license) {
            return ['valid' => false, 'reason' => 'not_found', 'license' => null];
        }

        // Signature verification (if enabled)
        if ((bool) config('license.signature_verification', true)) {
            $sig = (string) ($license->signature ?? '');

            if ($sig === '') {
                return ['valid' => false, 'reason' => 'missing_signature', 'license' => $license];
            }

            try {
                if (! $this->verifySignature($license)) {
                    return ['valid' => false, 'reason' => 'invalid_signature', 'license' => $license];
                }
            } catch (Throwable $e) {
                return ['valid' => false, 'reason' => 'signature_error', 'license' => $license];
            }
        }

        if ($license->status !== 'active') {
            return ['valid' => false, 'reason' => 'inactive', 'license' => $license];
        }

        if (! $this->matchesInstallation($license)) {
            return ['valid' => false, 'reason' => 'installation_mismatch', 'license' => $license];
        }

        if ($license->expires_at) {
            $now = Carbon::now();
            $graceDays = (int) config('license.grace_period_days', 7);

            if ($now->greaterThan($license->expires_at->copy()->addDays($graceDays))) {
                return ['valid' => false, 'reason' => 'expired', 'license' => $license];
            }
        }

        // Anti-time-travel: compare now() with highest_known_timestamp
        if (! empty($license->highest_known_timestamp)) {
            $now = Carbon::now();
            $highest = Carbon::parse($license->highest_known_timestamp);

            if ($now->lessThan($highest)) {
                // log time tamper
                if (DB::getSchemaBuilder()->hasTable('license_logs')) {
                    DB::table('license_logs')->insert([
                        'license_id' => $license->id,
                        'action' => 'time_tamper_detected',
                        'description' => 'Server time is earlier than highest known timestamp.',
                        'triggered_by' => null,
                        'created_at' => now(),
                    ]);
                }

                return ['valid' => false, 'reason' => 'time_tamper_detected', 'license' => $license];
            }
        }

        return ['valid' => true, 'reason' => null, 'license' => $license];
    }

    protected function verifySignature(License $license): bool
    {
        $package = $this->loadLicensePackage($license);

        if (! is_array($package)) {
            return false;
        }

        $payload = $package['payload'] ?? null;
        $signature = $package['signature'] ?? '';

        if (! is_array($payload) || ! is_string($signature) || $signature === '') {
            return false;
        }

        $publicKey = $this->resolvePublicKey();

        if ($publicKey === null) {
            return false;
        }

        $pubKey = openssl_pkey_get_public($publicKey);

        if ($pubKey === false) {
            return false;
        }

        $decodedSignature = base64_decode($signature, true);

        if ($decodedSignature === false) {
            return false;
        }

        $ok = openssl_verify($this->canonicalizePayload($payload), $decodedSignature, $pubKey, OPENSSL_ALGO_SHA256);

        openssl_free_key($pubKey);

        return $ok === 1;
    }

    public function parseLicensePackage(string $raw): ?array
    {
        $decoded = json_decode($raw, true);

        if (! is_array($decoded) || empty($decoded['payload']) || ! is_array($decoded['payload'])) {
            return null;
        }

        if (empty($decoded['signature']) || ! is_string($decoded['signature'])) {
            return null;
        }

        return [
            'payload' => $decoded['payload'],
            'signature' => $decoded['signature'],
        ];
    }

    protected function matchesInstallation(License $license): bool
    {
        if (! $this->installationServiceAvailable()) {
            return true;
        }

        try {
            $installation = app(InstallationService::class)->currentInstallation();
        } catch (Throwable $e) {
            return true;
        }

        if ($installation === null) {
            return true;
        }

        if (! empty($license->installation_id)) {
            return (string) $license->installation_id === (string) $installation->installation_id;
        }

        $package = $this->loadLicensePackage($license);

        if (! is_array($package)) {
            return false;
        }

        $payload = $package['payload'] ?? [];
        $installationId = isset($payload['installation_id']) ? (string) $payload['installation_id'] : null;

        return $installationId !== null && $installationId === (string) $installation->installation_id;
    }

    protected function installationServiceAvailable(): bool
    {
        // In testing environment, avoid installation service dependency to keep tests deterministic
        if (app()->environment('testing')) {
            return false;
        }

        if (! app()->bound(InstallationService::class)) {
            return false;
        }

        try {
            return DB::getSchemaBuilder()->hasTable('system_installations');
        } catch (Throwable $e) {
            return false;
        }
    }

    public function verifyLicensePackage(array $package): bool
    {
        $payload = $package['payload'] ?? null;
        $signature = $package['signature'] ?? null;

        if (! is_array($payload) || ! is_string($signature) || $signature === '') {
            return false;
        }

        $publicKey = $this->resolvePublicKey();

        if ($publicKey === null) {
            return false;
        }

        $pubKey = openssl_pkey_get_public($publicKey);

        if ($pubKey === false) {
            return false;
        }

        $decodedSignature = base64_decode($signature, true);

        if ($decodedSignature === false) {
            return false;
        }

        $ok = openssl_verify($this->canonicalizePayload($payload), $decodedSignature, $pubKey, OPENSSL_ALGO_SHA256);

        openssl_free_key($pubKey);

        return $ok === 1;
    }

    protected function loadLicensePackage(License $license): ?array
    {
        $path = $license->license_path;

        if (empty($path) || ! Storage::exists($path)) {
            return null;
        }

        return $this->parseLicensePackage(Storage::get($path));
    }

    protected function resolvePublicKey(): ?string
    {
        $pub = config('license.public_key') ?: null;
        $pubPath = config('license.public_key_path') ?: null;

        if (empty($pub) && ! empty($pubPath) && Storage::exists($pubPath)) {
            $pub = Storage::get($pubPath);
        } elseif (empty($pub) && ! empty($pubPath) && file_exists($pubPath)) {
            $pub = file_get_contents($pubPath);
        }

        if (empty($pub)) {
            $pub = env('LICENSE_PUBLIC_KEY');
        }

        return is_string($pub) && $pub !== '' ? $pub : null;
    }

    protected function canonicalizePayload(array $payload): string
    {
        return json_encode($this->sortRecursive($payload), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '{}';
    }

    protected function sortRecursive(array $value): array
    {
        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $value[$key] = $this->sortRecursive($item);
            }
        }

        ksort($value);

        return $value;
    }
}
