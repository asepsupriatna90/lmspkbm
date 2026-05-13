<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsSiswa
{
    public function handle($request, Closure $next)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->isSiswa()) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
