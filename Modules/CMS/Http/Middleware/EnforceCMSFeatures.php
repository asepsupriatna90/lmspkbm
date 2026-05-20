<?php

namespace Modules\CMS\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\License\Services\FeatureGate;

class EnforceCMSFeatures
{
    protected $featureGate;

    public function __construct(FeatureGate $featureGate)
    {
        $this->featureGate = $featureGate;
    }

    public function handle(Request $request, Closure $next)
    {
        // Check custom domain lock for Free plan
        if (! $this->featureGate->check('custom_domain')) {
            // Force redirect to default domain if accessing custom domain
            $host = $request->getHost();
            $defaultDomain = config('app.url');

            if (! str_contains($defaultDomain, $host)) {
                return redirect($defaultDomain . $request->getRequestUri());
            }
        }

        // Add branding footer for Free plan
        if (! $this->featureGate->check('branding_removable')) {
            // This will be handled in the view composer
            $request->merge(['force_branding' => true]);
        }

        return $next($request);
    }
}