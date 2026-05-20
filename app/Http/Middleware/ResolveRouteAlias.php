<?php
namespace App\Http\Middleware;

use App\Services\RouteAliasService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ResolveRouteAlias
{
    /**
     * Handle an incoming request.
     * This middleware doesn't rewrite route names globally; it provides a helper
     * that other code can call (e.g., safe_route) or logs alias hits.
     */
    public function handle(Request $request, Closure $next)
    {
        // If set to 'log' mode, we simply log any alias resolutions encountered
        // The actual resolution is performed by safe_route() helper.
        return $next($request);
    }
}
