<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Modules\License\Entities\License;
use Modules\License\Services\FeatureGate;
use Modules\License\Services\LicenseValidator;
use Illuminate\Support\Facades\Storage;
use Modules\Subscription\Entities\Plan;

class LicenseActivationTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_plan_limits_apply_without_active_license()
    {
        $featureGate = $this->app->make(FeatureGate::class);

        $this->assertFalse($featureGate->check('cbt'));
        $this->assertEquals(50, $featureGate->limit('students'));
        $this->assertTrue($featureGate->enforce('students', 50));
        $this->assertFalse($featureGate->enforce('students', 51));
    }

    public function test_license_validator_accepts_active_license()
    {
        $plan = Plan::create([
            'name' => 'Premium',
            'slug' => 'premium',
            'description' => 'Paket Premium dengan fitur lengkap',
            'price_monthly' => 149000,
            'max_students' => 200,
            'max_tutors' => 5,
            'max_storage_mb' => 10000,
            'max_classes' => 20,
            'has_cbt' => true,
            'has_certificate' => true,
            'has_reporting' => true,
            'has_api' => true,
            'branding_removable' => true,
            'support_level' => 'priority',
            'is_active' => true,
            'features' => [],
        ]);

        $license = License::create([
            'license_key' => 'DEMO-PREMIUM-0001',
            'domain' => 'localhost',
            'institution_name' => 'PKBM Demo',
            'plan_id' => $plan->id,
            'status' => 'active',
            'license_type' => 'trial',
            'activated_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addYear(),
        ]);

        // Only create and sign test fixtures when signature verification is enabled in testing env
        if (env('LICENSE_SIGNATURE_VERIFICATION', true)) {
            if (! is_dir(base_path('tests/Fixtures/keys'))) {
                mkdir(base_path('tests/Fixtures/keys'), 0777, true);
            }

            // raw payload stored as license file
            $raw = json_encode(['license_key' => $license->license_key, 'domain' => $license->domain, 'plan' => 'premium']);

            // generate RSA keypair for testing
            $privateKeyResource = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
            openssl_pkey_export($privateKeyResource, $privateKeyPem);
            $pubDetails = openssl_pkey_get_details($privateKeyResource);
            $publicKeyPem = $pubDetails['key'];

            // write public/private keys to test fixtures (kept separate from production keys)
            file_put_contents(base_path('tests/Fixtures/keys/testing_private.pem'), $privateKeyPem);
            file_put_contents(base_path('tests/Fixtures/keys/testing_public.pem'), $publicKeyPem);

            // sign payload with private key resource
            openssl_sign($raw, $signature, $privateKeyResource, OPENSSL_ALGO_SHA256);

            // write license file to storage disk so LicenseValidator can access via Storage::get
            Storage::disk('local')->put('licenses/valid-premium.lic', $raw);

            // update license record with signature and path
            $license->signature = base64_encode($signature);
            $license->license_path = 'licenses/valid-premium.lic';
            $license->save();

            // make validator use our test public key file
            config(['license.public_key_path' => base_path('tests/Fixtures/keys/testing_public.pem')]);
        }

        $validator = $this->app->make(LicenseValidator::class);
        $result = $validator->validate($license);

        $this->assertTrue($result['valid']);
        $this->assertNull($result['reason']);
        $this->assertEquals('DEMO-PREMIUM-0001', $result['license']->license_key);

        $featureGate = $this->app->make(FeatureGate::class);
        $this->assertTrue($featureGate->check('cbt', $license));
        $this->assertEquals(200, $featureGate->limit('students', $license));
        $this->assertTrue($featureGate->enforce('students', 200, $license));
        $this->assertFalse($featureGate->enforce('students', 201, $license));
    }

    public function test_license_validator_rejects_expired_license_after_grace_period()
    {
        $plan = Plan::create([
            'name' => 'Premium',
            'slug' => 'premium-expired',
            'description' => 'Paket untuk pengujian masa kadaluarsa',
            'price_monthly' => 149000,
            'max_students' => 200,
            'max_tutors' => 5,
            'max_storage_mb' => 10000,
            'max_classes' => 20,
            'has_cbt' => true,
            'has_certificate' => true,
            'has_reporting' => true,
            'has_api' => true,
            'branding_removable' => true,
            'support_level' => 'priority',
            'is_active' => true,
            'features' => [],
        ]);

        $license = License::create([
            'license_key' => 'EXPIRED-TRIAL-0001',
            'domain' => 'localhost',
            'institution_name' => 'PKBM Demo',
            'plan_id' => $plan->id,
            'status' => 'active',
            'license_type' => 'trial',
            'activated_at' => Carbon::now()->subYear(),
            'expires_at' => Carbon::now()->subDays(30),
        ]);

        if (env('LICENSE_SIGNATURE_VERIFICATION', true)) {
            if (! is_dir(base_path('tests/Fixtures/keys'))) {
                mkdir(base_path('tests/Fixtures/keys'), 0777, true);
            }

            $raw = json_encode(['license_key' => $license->license_key, 'domain' => $license->domain, 'plan' => 'premium']);

            // generate RSA keypair
            $privateKeyResource = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
            openssl_pkey_export($privateKeyResource, $privateKeyPem);
            $pubDetails = openssl_pkey_get_details($privateKeyResource);
            $publicKeyPem = $pubDetails['key'];

            file_put_contents(base_path('tests/Fixtures/keys/testing_private.pem'), $privateKeyPem);
            file_put_contents(base_path('tests/Fixtures/keys/testing_public.pem'), $publicKeyPem);

            openssl_sign($raw, $signature, $privateKeyResource, OPENSSL_ALGO_SHA256);

            Storage::disk('local')->put('licenses/expired-premium.lic', $raw);

            $license->signature = base64_encode($signature);
            $license->license_path = 'licenses/expired-premium.lic';
            $license->save();

            config(['license.public_key_path' => base_path('tests/Fixtures/keys/testing_public.pem')]);
        }

        $validator = $this->app->make(LicenseValidator::class);
        $result = $validator->validate($license);

        $this->assertFalse($result['valid']);
        $this->assertEquals('expired', $result['reason']);
    }
}
