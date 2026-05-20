<?php

namespace Modules\License\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\License\Services\LicenseService;

class LicenseValid
{
    protected $licenseService;

    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }

    public function handle(Request $request, Closure $next)
    {
        // Development-safe bypass: allow local, debug environments to run without a valid license.
        if (app()->isLocal() && config('app.debug')) {
            Log::info('LicenseValid middleware bypassed in local debug environment');
            return $next($request);
        }

        $result = $this->licenseService->validateCurrent($request);

        if (! $result['valid']) {
            Log::warning('License check failed: ' . ($result['reason'] ?? 'unknown'));

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'license_invalid',
                    'reason' => $result['reason'] ?? 'unknown',
                    'redirect' => route('license.upgrade', ['feature' => 'premium']),
                ], 403);
            }

            return redirect()->route('license.upgrade', ['feature' => 'premium']);
        }

        return $next($request);
    }
}

