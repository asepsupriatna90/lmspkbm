<?php

namespace Modules\License\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Modules\License\Entities\License as LicenseModel;
use Modules\License\Services\FeatureGate;
use Modules\License\Services\LicenseValidator;
use Modules\Subscription\Entities\Plan;

class LicenseController extends Controller
{
    protected $featureGate;

    public function __construct(FeatureGate $featureGate)
    {
        $this->featureGate = $featureGate;
    }

    /**
     * Normalize domain string for comparison (remove scheme, www, port, lowercase)
     */
    protected function normalizeDomain(string $domain): string
    {
        $d = trim(strtolower($domain));
        $d = preg_replace('#^https?://#', '', $d);
        $d = preg_replace('#^www\.#', '', $d);
        $d = preg_replace('#:\d+$#', '', $d);
        return (string) $d;
    }

    /**
     * Show license upgrade page
     */
    public function upgrade(Request $request)
    {
        $feature = $request->get('feature', 'premium');

        // Get current license info
        $currentLimits = [
            'students' => $this->featureGate->limit('max_students'),
            'tutors' => $this->featureGate->limit('max_tutors'),
            'classes' => $this->featureGate->limit('max_classes'),
            'storage_mb' => $this->featureGate->limit('storage_mb'),
        ];

        // Premium features
        $premiumFeatures = [
            'branding_removable' => 'Hapus Branding PKBM',
            'custom_domain' => 'Domain Kustom',
            'cbt' => 'Ujian Online (CBT)',
            'lms' => 'Learning Management System',
            'advanced_reporting' => 'Laporan Lanjutan',
            'api_access' => 'API Access',
            'priority_support' => 'Dukungan Prioritas',
        ];

        return view('license::upgrade', compact('feature', 'currentLimits', 'premiumFeatures'));
    }

    /**
     * Handle uploaded .lic file and activate license
     */
    public function activate(Request $request, LicenseValidator $validator)
    {
        $request->validate([
            'license_file' => ['required','file','max:2048'],
        ]);

        $file = $request->file('license_file');

        if (strtolower((string) $file->getClientOriginalExtension()) !== 'lic') {
            return back()->with('error', 'File license harus berformat .lic.');
        }

        $raw = file_get_contents($file->getRealPath());
        $package = $validator->parseLicensePackage((string) $raw);

        if (! is_array($package)) {
            return back()->with('error', 'File license tidak valid. Gunakan format .lic dengan payload dan signature.');
        }

        if (! $validator->verifyLicensePackage($package)) {
            return back()->with('error', 'Signature license tidak valid.');
        }

        $payload = $package['payload'];

        foreach (['license_key','installation_id','domain','plan','expires_at'] as $requiredKey) {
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

        $license = LicenseModel::updateOrCreate(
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
                'description' => 'License uploaded via license upgrade page.',
                'triggered_by' => (string) optional($request->user())->id,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('license.upgrade')->with('success', 'License berhasil diaktivasi.');
    }
}