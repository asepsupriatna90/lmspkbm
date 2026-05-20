<?php

namespace Modules\License\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\License\Services\LicenseService;

class PlanCheck
{
    protected $licenseService;

    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }

    public function handle(Request $request, Closure $next, string $feature)
    {
        // Development-safe bypass: allow local, debug environments to run without plan checks.
        if (app()->isLocal() && config('app.debug')) {
            return $next($request);
        }

        if (! $this->licenseService->allowsFeature($feature, $request)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'feature_locked',
                    'feature' => $feature,
                    'redirect' => route('license.upgrade', ['feature' => $feature]),
                ], 403);
            }

            return redirect()->route('license.upgrade', ['feature' => $feature]);
        }

        return $next($request);
    }
}
