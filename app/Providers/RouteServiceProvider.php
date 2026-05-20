<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    protected $namespace = 'App\\Http\\Controllers';

    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/admin.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/tutor.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/siswa.php'));

            Route::middleware('web')
                ->group(base_path('routes/cms.php'));

            Route::middleware('web')
                ->group(base_path('routes/academic.php'));

            Route::middleware('web')
                ->group(base_path('routes/lms.php'));

            Route::middleware('web')
                ->group(base_path('routes/cbt.php'));

            Route::middleware('api')
                ->prefix('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware('web')->group(function () {
                Route::fallback(function () {
                    return redirect()->route('login');
                });
            });
        });
    }

    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('cbt-cbt-actions', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });

        // CBT specific rate limiting for high-concurrency protection
        RateLimiter::for('cbt-autosave', function (Request $request) {
            return Limit::perMinute(12)->by($request->user()?->id ?: $request->ip()); // 1 autosave per 5 seconds
        });

        RateLimiter::for('cbt-submit', function (Request $request) {
            return Limit::perMinute(2)->by($request->user()?->id ?: $request->ip()); // 1 submit per 30 seconds
        });
    }
}
