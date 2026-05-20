<?php

namespace Modules\Installation\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Modules\Installation\Services\InstallationService;
use Modules\License\Entities\License;
use Modules\License\Services\LicenseValidator;
use Modules\Subscription\Entities\Plan;

class WizardController extends Controller
{
    protected InstallationService $installationService;
    protected LicenseValidator $licenseValidator;

    public function __construct(InstallationService $installationService, LicenseValidator $licenseValidator)
    {
        $this->installationService = $installationService;
        $this->licenseValidator = $licenseValidator;
    }

    public function show(Request $request)
    {
        if ($this->installationService->isInstalled()) {
            return redirect()->route('login');
        }

        return view('installation::wizard', [
            'requirements' => $this->serverRequirements(),
            'appVersion' => config('app.version', '1.0.0'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:150',
            'app_url' => 'required|url|max:255',
            'app_timezone' => 'nullable|string|max:100',
            'app_locale' => 'nullable|string|max:10',
            'institution_name' => 'required|string|max:150',
            'npsn' => 'nullable|string|max:50',
            'school_email' => 'required|email|max:255',
            'school_phone' => 'nullable|string|max:100',
            'school_address' => 'nullable|string|max:500',
            'school_subdistrict' => 'nullable|string|max:150',
            'school_city' => 'nullable|string|max:150',
            'school_province' => 'nullable|string|max:150',
            'school_postal_code' => 'nullable|string|max:20',
            'school_website' => 'nullable|url|max:255',
            'head_name' => 'nullable|string|max:150',
            'short_app_name' => 'nullable|string|max:50',
            'footer_text' => 'nullable|string|max:255',
            'admin_name' => 'required|string|max:150',
            'admin_email' => 'required|email|max:255',
            'admin_password' => 'required|string|min:8|confirmed',
            'db_host' => 'required|string|max:100',
            'db_port' => 'required|numeric',
            'db_database' => 'required|string|max:100',
            'db_username' => 'required|string|max:100',
            'db_password' => 'nullable|string|max:100',
            'school_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'school_favicon' => 'nullable|image|mimes:jpeg,png,jpg,ico|max:1024',
            'license_file' => 'nullable|file|mimes:lic|max:2048',
        ]);

        $this->installationService->writeEnvironmentFile([
            'app_name' => $validated['app_name'],
            'app_url' => $validated['app_url'],
            'app_timezone' => $validated['app_timezone'] ?? config('app.timezone', 'UTC'),
            'app_locale' => $validated['app_locale'] ?? config('app.locale', 'en'),
            'db_host' => $validated['db_host'],
            'db_port' => $validated['db_port'],
            'db_database' => $validated['db_database'],
            'db_username' => $validated['db_username'],
            'db_password' => $validated['db_password'] ?? '',
        ]);

        if (! $this->installationService->testDatabaseConnection($validated)) {
            return back()->withInput()->withErrors(['db_database' => 'Koneksi database gagal. Periksa kredensial dan coba lagi.']);
        }

        config([
            'app.name' => $validated['app_name'],
            'app.url' => $validated['app_url'],
            'app.locale' => $validated['app_locale'] ?? config('app.locale', 'en'),
            'app.timezone' => $validated['app_timezone'] ?? config('app.timezone', 'UTC'),
            'database.connections.mysql.host' => $validated['db_host'],
            'database.connections.mysql.port' => $validated['db_port'],
            'database.connections.mysql.database' => $validated['db_database'],
            'database.connections.mysql.username' => $validated['db_username'],
            'database.connections.mysql.password' => $validated['db_password'] ?? '',
        ]);

        Artisan::call('key:generate', ['--force' => true]);
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true, '--class' => 'Database\\Seeders\\LicensePlanSeeder']);

        $installation = $this->installationService->createInstallation([
            'app_name' => $validated['app_name'],
            'institution_name' => $validated['institution_name'],
            'app_url' => $validated['app_url'],
            'current_plan' => 'free',
        ]);

        $this->persistGeneralSettings($validated, $installation);
        $this->createAdminAccount($validated);

        if ($request->hasFile('license_file')) {
            $this->activateLicenseFromFile($request->file('license_file'), $installation, $validated);
        } else {
            $this->createFreeLicense($installation, $validated);
        }

        return redirect()->route('login')->with('status', 'Instalasi selesai. Silakan masuk untuk melanjutkan.');
    }

    protected function persistGeneralSettings(array $validated, $installation): void
    {
        $settings = [
            'app_name' => $validated['app_name'],
            'app_url' => $validated['app_url'],
            'app_timezone' => $validated['app_timezone'] ?? config('app.timezone', 'UTC'),
            'app_locale' => $validated['app_locale'] ?? config('app.locale', 'en'),
            'institution_name' => $validated['institution_name'],
            'npsn' => $validated['npsn'] ?? null,
            'school_email' => $validated['school_email'],
            'school_phone' => $validated['school_phone'] ?? null,
            'school_address' => $validated['school_address'] ?? null,
            'school_subdistrict' => $validated['school_subdistrict'] ?? null,
            'school_city' => $validated['school_city'] ?? null,
            'school_province' => $validated['school_province'] ?? null,
            'school_postal_code' => $validated['school_postal_code'] ?? null,
            'school_website' => $validated['school_website'] ?? null,
            'head_name' => $validated['head_name'] ?? null,
            'short_app_name' => $validated['short_app_name'] ?? null,
            'footer_text' => $validated['footer_text'] ?? null,
        ];

        if (request()->hasFile('school_logo')) {
            $settings['school_logo'] = request()->file('school_logo')->store('logo', 'public');
        }

        if (request()->hasFile('school_favicon')) {
            $settings['school_favicon'] = request()->file('school_favicon')->store('favicon', 'public');
        }

        foreach ($settings as $key => $value) {
            DB::table('general_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $value,
                    'type' => in_array($key, ['school_logo', 'school_favicon']) ? 'image' : 'text',
                    'group' => 'general',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $value,
                    'group' => 'general',
                    'type' => in_array($key, ['school_logo', 'school_favicon']) ? 'image' : 'text',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    protected function createAdminAccount(array $validated): void
    {
        if (! User::where('role', 'admin')->exists()) {
            User::create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['admin_password']),
                'role' => 'admin',
                'status' => true,
            ]);
        }
    }

    protected function activateLicenseFromFile($licenseFile, $installation, array $validated): void
    {
        $raw = file_get_contents($licenseFile->getRealPath());
        $package = $this->licenseValidator->parseLicensePackage((string) $raw);

        if (! is_array($package) || ! $this->licenseValidator->verifyLicensePackage($package)) {
            abort(422, 'File license tidak valid. Pastikan file .lic benar dan signature valid.');
        }

        $payload = $package['payload'];
        foreach (['license_key', 'installation_id', 'domain', 'plan', 'expires_at'] as $requiredKey) {
            if (empty($payload[$requiredKey])) {
                abort(422, 'Field license wajib tidak lengkap: ' . $requiredKey);
            }
        }

        $requestDomain = $this->normalizeDomain(parse_url($validated['app_url'], PHP_URL_HOST) ?: request()->getHost());
        $licenseDomain = $this->normalizeDomain((string) $payload['domain']);

        if ($licenseDomain !== '' && $requestDomain !== '' && $licenseDomain !== $requestDomain) {
            abort(422, 'Domain license tidak sesuai dengan domain aplikasi saat ini.');
        }

        if ((string) $payload['installation_id'] !== (string) $installation->installation_id) {
            abort(422, 'License tidak cocok dengan instalasi aplikasi saat ini.');
        }

        $planKey = strtolower((string) $payload['plan']);
        $plan = Plan::whereRaw('LOWER(slug) = ?', [$planKey])
            ->orWhereRaw('LOWER(name) = ?', [$planKey])
            ->first();

        if (! $plan) {
            abort(422, 'Plan pada license tidak dikenali.');
        }

        $path = 'license/' . $payload['license_key'] . '.lic';
        Storage::put($path, $raw);

        License::updateOrCreate(
            ['license_key' => (string) $payload['license_key']],
            [
                'installation_id' => (string) $payload['installation_id'],
                'institution_name' => (string) ($payload['institution_name'] ?? $validated['institution_name']),
                'domain' => $licenseDomain,
                'plan_id' => $plan->id,
                'status' => 'active',
                'license_type' => 'premium',
                'activated_at' => now(),
                'expires_at' => $payload['expires_at'] ? Carbon::parse($payload['expires_at']) : null,
                'grace_period_until' => $payload['expires_at'] ? Carbon::parse($payload['expires_at'])->addDays(config('license.grace_period_days', 7)) : null,
                'last_verified_at' => now(),
                'offline_cache_expires_at' => now()->addMinutes(config('license.cache_minutes', 10080)),
                'license_path' => $path,
                'signature' => (string) $package['signature'],
                'highest_known_timestamp' => now(),
            ]
        );

        $installation->update(['current_plan' => $plan->slug]);
    }

    protected function createFreeLicense($installation, array $validated): void
    {
        $plan = Plan::firstOrCreate(
            ['slug' => 'free'],
            [
                'name' => 'Free',
                'description' => 'Paket Free default untuk lembaga kecil dengan batasan fitur.',
                'price_monthly' => 0,
                'max_students' => 50,
                'max_tutors' => 5,
                'max_storage_mb' => 1000,
                'max_classes' => 3,
                'has_cbt' => false,
                'has_lms' => false,
                'has_certificate' => false,
                'has_reporting' => false,
                'has_api' => false,
                'branding_removable' => false,
                'support_level' => 'community',
                'is_active' => true,
                'features' => [],
            ]
        );

        License::updateOrCreate(
            ['license_key' => 'FREE-' . Str::upper(Str::random(16))],
            [
                'installation_id' => $installation->installation_id,
                'institution_name' => $validated['institution_name'],
                'domain' => $installation->domain,
                'plan_id' => $plan->id,
                'status' => 'active',
                'license_type' => 'free',
                'activated_at' => now(),
                'expires_at' => null,
                'grace_period_until' => null,
                'last_verified_at' => now(),
                'offline_cache_expires_at' => now()->addMinutes(config('license.cache_minutes', 10080)),
                'license_path' => null,
                'signature' => null,
                'highest_known_timestamp' => now(),
            ]
        );
    }

    protected function normalizeDomain(string $domain): string
    {
        $domain = trim(strtolower($domain));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = preg_replace('#/.*$#', '', $domain);
        $domain = preg_replace('/^www\./', '', $domain);

        return (string) $domain;
    }

    protected function serverRequirements(): array
    {
        return [
            'php_version' => [
                'label' => 'PHP Version',
                'value' => PHP_VERSION,
                'required' => version_compare(PHP_VERSION, '8.0.0', '>='),
            ],
            'extensions' => [
                'openssl' => extension_loaded('openssl'),
                'pdo_mysql' => extension_loaded('pdo_mysql'),
                'fileinfo' => extension_loaded('fileinfo'),
                'mbstring' => extension_loaded('mbstring'),
                'tokenizer' => extension_loaded('tokenizer'),
                'xml' => extension_loaded('xml'),
                'ctype' => extension_loaded('ctype'),
            ],
            'writable' => [
                'storage' => is_writable(storage_path()),
                'bootstrap_cache' => is_writable(base_path('bootstrap/cache')),
            ],
        ];
    }
}
