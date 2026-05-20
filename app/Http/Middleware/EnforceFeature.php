<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Modules\License\Facades\FeatureGate;

class EnforceFeature
{
    public function handle(Request $request, Closure $next, $feature)
    {
        if (! FeatureGate::check($feature)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'feature_locked',
                    'feature' => $feature,
                    'message' => 'Fitur ini tersedia pada paket berbayar.'
                ], 402);
            }

            // Share flag with views so pages can render overlay (no redirect)
            View::share('feature_locked', $feature);
            session()->flash('feature_locked', $feature);
            return $next($request);
        }

        return $next($request);
    }
}
