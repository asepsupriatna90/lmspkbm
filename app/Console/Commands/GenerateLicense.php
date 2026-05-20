<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Modules\Subscription\Entities\Plan;

class GenerateLicense extends Command
{
    protected $signature = 'license:generate
        {--plan=premium : Plan slug or name}
        {--domain=localhost : Domain bound to the license}
        {--installation-id= : Installation ID bound to the license}
        {--days=30 : License validity in days}
        {--institution=PKBM Smart Learning Platform : Institution name}
        {--license-key= : License key to use}
        {--output= : Output file path relative to storage/app}';

    protected $description = 'Generate a signed .lic file for local license testing';

    public function handle()
    {
        $privateKey = $this->resolvePrivateKey();

        if ($privateKey === null) {
            $this->error('LICENSE_PRIVATE_KEY atau LICENSE_PRIVATE_KEY_PATH harus tersedia untuk menandatangani file license.');

            return self::FAILURE;
        }

        $plan = Plan::query()
            ->whereRaw('LOWER(slug) = ?', [strtolower((string) $this->option('plan'))])
            ->orWhereRaw('LOWER(name) = ?', [strtolower((string) $this->option('plan'))])
            ->first();

        $licenseKey = (string) ($this->option('license-key') ?: 'PKBMSLP-' . strtoupper(substr(bin2hex(random_bytes(6)), 0, 12)));
        $days = max(1, (int) $this->option('days'));
        $expiresAt = now()->addDays($days);

$installationId = (string) $this->option('installation-id');

        if ($installationId === '') {
            $installationId = env('LICENSE_INSTALLATION_ID', '');
        }

        if ($installationId === '' && class_exists(\Modules\Installation\Services\InstallationService::class)) {
            $installation = app(\Modules\Installation\Services\InstallationService::class)->currentInstallation();
            $installationId = $installation?->installation_id ?: '';
        }

        if ($installationId === '') {
            $this->error('Installation ID harus ditentukan dengan --installation-id atau LICENSE_INSTALLATION_ID.');
            return self::FAILURE;
        }

        $payload = [
            'license_key' => $licenseKey,
            'installation_id' => $installationId,
            'institution_name' => (string) $this->option('institution'),
            'plan' => (string) ($plan->slug ?? $plan->name ?? $this->option('plan')),
            'domain' => (string) $this->option('domain'),
            'issued_at' => now()->toDateString(),
            'expires_at' => $expiresAt->toDateString(),
            'limits' => $this->resolveLimits($plan),
        ];

        $canonicalPayload = $this->canonicalizePayload($payload);
        $signature = '';

        if (! openssl_sign($canonicalPayload, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            $this->error('Gagal menandatangani payload license.');

            return self::FAILURE;
        }

        $package = [
            'payload' => $payload,
            'signature' => base64_encode($signature),
        ];

        $output = (string) ($this->option('output') ?: ('license/' . $licenseKey . '.lic'));
        Storage::put($output, json_encode($package, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        $this->info('License generated: ' . storage_path('app/' . $output));

        return self::SUCCESS;
    }

    protected function resolvePrivateKey(): mixed
    {
        $privateKey = env('LICENSE_PRIVATE_KEY');
        $privateKeyPath = env('LICENSE_PRIVATE_KEY_PATH');

        if (is_string($privateKey) && $privateKey !== '') {
            return openssl_pkey_get_private($privateKey) ?: null;
        }

        if (is_string($privateKeyPath) && $privateKeyPath !== '' && file_exists($privateKeyPath)) {
            return openssl_pkey_get_private(file_get_contents($privateKeyPath)) ?: null;
        }

        return null;
    }

    protected function resolveLimits(?Plan $plan): array
    {
        if ($plan) {
            return array_filter([
                'max_students' => $plan->max_students,
                'max_tutors' => $plan->max_tutors,
                'max_storage_mb' => $plan->max_storage_mb,
                'max_classes' => $plan->max_classes,
                'has_cbt' => (bool) $plan->has_cbt,
                'has_certificate' => (bool) $plan->has_certificate,
                'has_reporting' => (bool) $plan->has_reporting,
                'has_api' => (bool) $plan->has_api,
                'branding_removable' => (bool) $plan->branding_removable,
            ], static fn ($value) => $value !== null);
        }

        return config('license.free_limits', []);
    }

    protected function canonicalizePayload(array $payload): string
    {
        $payload = $this->sortRecursive($payload);

        return json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '{}';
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