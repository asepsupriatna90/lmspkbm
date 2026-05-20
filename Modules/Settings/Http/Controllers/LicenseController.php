<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\License\Entities\License;
use Modules\License\Services\LicenseService;
use Modules\License\Services\LicenseValidator;
use Modules\Subscription\Entities\Plan;

class LicenseController extends Controller
{
    protected $licenseService;

    protected $licenseValidator;

    public function __construct(LicenseService $licenseService, LicenseValidator $licenseValidator)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->licenseService = $licenseService;
        $this->licenseValidator = $licenseValidator;
    }

    public function index(Request $request)
    {
        $license = $this->licenseService->currentLicense($request);
        $validation = $this->licenseService->validateCurrent($request);
        $plans = Plan::orderBy('name')->get();

        $usage = [
            'students' => \App\User::where('role', 'siswa')->count(),
            'tutors' => \App\User::where('role', 'tutor')->count(),
            'classes' => DB::table('classrooms')->count(),
        ];

        return view('settings::admin.license.index', [
            'title' => 'License Management',
            'license' => $license,
            'validation' => $validation,
            'plans' => $plans,
            'usage' => $usage,
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'license_file' => ['required', 'file', 'max:2048'],
        ]);

        $file = $request->file('license_file');

        if (strtolower((string) $file->getClientOriginalExtension()) !== 'lic') {
            return back()->with('error', 'File license harus berformat .lic.');
        }

        $raw = file_get_contents($file->getRealPath());
        $package = $this->licenseValidator->parseLicensePackage((string) $raw);

        if (! is_array($package)) {
            return back()->with('error', 'File license tidak valid. Gunakan format .lic dengan payload dan signature.');
        }

        if (! $this->licenseValidator->verifyLicensePackage($package)) {
            return back()->with('error', 'Signature license tidak valid.');
        }

        $payload = $package['payload'];

        foreach (['license_key', 'installation_id', 'domain', 'plan', 'expires_at'] as $requiredKey) {
            if (empty($payload[$requiredKey])) {
                return back()->with('error', 'Field license wajib tidak lengkap: ' . $requiredKey);
            }
        }

        $licenseDomain = $this->normalizeDomain((string) $payload['domain']);
        $requestDomain = $this->normalizeDomain((string) $request->getHost());

        if ($licenseDomain !== '' && $requestDomain !== '' && $licenseDomain !== $requestDomain) {
            return back()->with('error', 'Domain license tidak sesuai dengan domain aplikasi saat ini.');
        }

        if (class_exists(\Modules\Installation\Services\InstallationService::class)) {
            $installation = app(\Modules\Installation\Services\InstallationService::class)->currentInstallation();
            if ($installation && $installation->installation_id !== (string) $payload['installation_id']) {
                return back()->with('error', 'License tidak cocok dengan instalasi aplikasi saat ini.');
            }
        }

        $planKey = strtolower((string) $payload['plan']);
        $plan = Plan::whereRaw('LOWER(slug) = ?', [$planKey])
            ->orWhereRaw('LOWER(name) = ?', [$planKey])
            ->first();

        if (! $plan) {
            return back()->with('error', 'Plan pada license tidak dikenali.');
        }

        $path = 'license/' . $payload['license_key'] . '.lic';
        Storage::put($path, $raw);

        $expiresAt = Carbon::parse((string) $payload['expires_at']);
        $gracePeriodDays = (int) config('license.grace_period_days', 7);

        $license = License::updateOrCreate(
            ['license_key' => (string) $payload['license_key']],
            [
                'installation_id' => (string) $payload['installation_id'],
                'institution_name' => (string) ($payload['institution_name'] ?? config('app.name')),
                'domain' => $licenseDomain,
                'plan_id' => $plan->id,
                'status' => 'active',
                'activated_at' => now(),
                'expires_at' => $expiresAt,
                'grace_period_until' => $expiresAt->copy()->addDays($gracePeriodDays),
                'last_verified_at' => now(),
                'highest_known_timestamp' => now(),
                'license_path' => $path,
                'signature' => (string) $package['signature'],
            ]
        );

        if (DB::getSchemaBuilder()->hasTable('license_logs')) {
            DB::table('license_logs')->insert([
                'license_id' => $license->id,
                'action' => 'activated',
                'description' => 'License uploaded via settings panel.',
                'triggered_by' => (string) optional($request->user())->id,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('settings.license.index')->with('success', 'License berhasil diaktivasi.');
    }

    public function deactivate(Request $request)
    {
        $license = $this->licenseService->currentLicense($request);

        if (! $license) {
            return back()->with('error', 'Tidak ada license aktif untuk dinonaktifkan.');
        }

        $license->update([
            'status' => 'suspended',
            'last_verified_at' => now(),
        ]);

        if (DB::getSchemaBuilder()->hasTable('license_logs')) {
            DB::table('license_logs')->insert([
                'license_id' => $license->id,
                'action' => 'deactivated',
                'description' => 'License manually deactivated from settings panel.',
                'triggered_by' => (string) optional($request->user())->id,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('settings.license.index')->with('success', 'License berhasil dinonaktifkan.');
    }

    protected function normalizeDomain(string $domain): string
    {
        $domain = trim(strtolower($domain));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = preg_replace('#/.*$#', '', $domain);
        $domain = preg_replace('/^www\./', '', $domain);

        return (string) $domain;
    }
}
