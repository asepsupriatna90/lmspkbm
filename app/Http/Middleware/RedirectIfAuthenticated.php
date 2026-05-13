<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->isActive()) {
                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard');
                }

                if ($user->role === 'tutor') {
                    return redirect()->route('tutor.dashboard');
                }

                return redirect()->route('siswa.dashboard');
            }
        }

        return $next($request);
    }
}
