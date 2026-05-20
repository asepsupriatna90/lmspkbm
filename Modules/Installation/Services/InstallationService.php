<?php

namespace Modules\Installation\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Modules\Installation\Entities\Installation;

class InstallationService
{
    public function isInstalled(): bool
    {
        if (! $this->hasEnvFile()) {
            return false;
        }

        if (! $this->isDatabaseConfigured()) {
            return false;
        }

        if (! $this->hasCoreTables()) {
            return false;
        }

        return Installation::query()->exists();
    }

    public function currentInstallation(): ?Installation
    {
        try {
            return Installation::query()->latest('id')->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function createInstallation(array $data): Installation
    {
        $domain = $this->resolveDomain($data['app_url'] ?? $data['domain'] ?? null);

        return Installation::create([
            'installation_id' => Str::uuid()->toString(),
            'domain' => $domain,
            'server_fingerprint' => $this->buildFingerprint(),
            'app_name' => $data['app_name'],
            'institution_name' => $data['institution_name'],
            'app_version' => config('app.version', '1.0.0'),
            'installed_at' => now(),
            'current_plan' => $data['current_plan'] ?? 'free',
            'status' => config('installation.default_status', 'active'),
        ]);
    }

    public function writeEnvironmentFile(array $data): void
    {
        $envPath = base_path('.env');
        $examplePath = base_path('.env.example');

        if (! File::exists($envPath) && File::exists($examplePath)) {
            File::copy($examplePath, $envPath);
        } elseif (! File::exists($envPath)) {
            File::put($envPath, '');
        }

        $contents = File::get($envPath) ?: '';

        $replacements = [
            'APP_NAME' => $data['app_name'] ?? config('app.name'),
            'APP_URL' => $data['app_url'] ?? config('app.url'),
            'APP_LOCALE' => $data['app_locale'] ?? config('app.locale', 'en'),
            'APP_TIMEZONE' => $data['app_timezone'] ?? config('app.timezone', 'UTC'),
            'DB_CONNECTION' => $data['db_connection'] ?? 'mysql',
            'DB_HOST' => $data['db_host'] ?? env('DB_HOST', '127.0.0.1'),
            'DB_PORT' => $data['db_port'] ?? env('DB_PORT', '3306'),
            'DB_DATABASE' => $data['db_database'] ?? env('DB_DATABASE', ''),
            'DB_USERNAME' => $data['db_username'] ?? env('DB_USERNAME', ''),
            'DB_PASSWORD' => $data['db_password'] ?? env('DB_PASSWORD', ''),
        ];

        foreach ($replacements as $key => $value) {
            $contents = $this->setEnvValue($contents, $key, $value);
        }

        File::put($envPath, $contents);
    }

    protected function setEnvValue(string $contents, string $key, $value): string
    {
        $value = (string) $value;
        $safeValue = str_contains($value, ' ') ? '"' . addcslashes($value, '"') . '"' : $value;

        if (preg_match('/^' . preg_quote($key, '/') . '=.*/m', $contents)) {
            return preg_replace('/^' . preg_quote($key, '/') . '=.*/m', $key . '=' . $safeValue, $contents);
        }

        return rtrim($contents, "\n") . "\n" . $key . '=' . $safeValue . "\n";
    }

    public function testDatabaseConnection(array $connection): bool
    {
        $host = $connection['db_host'] ?? '127.0.0.1';
        $port = $connection['db_port'] ?? '3306';
        $database = $connection['db_database'] ?? '';
        $username = $connection['db_username'] ?? '';
        $password = $connection['db_password'] ?? '';

        if ($database === '') {
            return false;
        }

        try {
            $pdo = new \PDO(
                sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $database),
                $username,
                $password,
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_TIMEOUT => 5,
                ]
            );

            return (bool) $pdo->query('select 1');
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function hasEnvFile(): bool
    {
        return File::exists(base_path('.env'));
    }

    protected function isDatabaseConfigured(): bool
    {
        try {
            /** @var \Illuminate\Database\Connection $connection */
            $connection = DB::connection();
            $connection->getPdo();

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function hasCoreTables(): bool
    {
        try {
            return Schema::hasTable('users') && Schema::hasTable('system_installations');
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function resolveDomain(?string $url = null): string
    {
        if (! empty($url)) {
            $domain = parse_url($url, PHP_URL_HOST);

            if (is_string($domain) && $domain !== '') {
                return $domain;
            }

            return $url;
        }

        $host = parse_url((string) config('app.url'), PHP_URL_HOST);

        return is_string($host) && $host !== '' ? $host : request()->getHost();
    }

    protected function buildFingerprint(): string
    {
        $seed = config('installation.server_fingerprint_seed');
        $parts = [
            php_uname('s'),
            php_uname('r'),
            php_uname('m'),
            gethostname(),
            config('app.url'),
            $seed,
        ];

        return hash('sha256', implode('|', $parts));
    }
}
