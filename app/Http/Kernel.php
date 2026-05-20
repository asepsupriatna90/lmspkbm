<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middleware = [
        \App\Http\Middleware\TrustProxies::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Modules\Installation\Http\Middleware\InstallationCheck::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
        'api' => [
            'throttle:60,1',
            \Modules\Installation\Http\Middleware\InstallationCheck::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        'role' => \Modules\Core\Http\Middleware\Role::class,
        'role.admin' => \Modules\Core\Http\Middleware\IsAdmin::class,
        'role.tutor' => \Modules\Core\Http\Middleware\IsTutor::class,
        'role.pengawas' => \Modules\Core\Http\Middleware\IsPengawas::class,
        'role.siswa' => \Modules\Core\Http\Middleware\IsSiswa::class,
        'license.valid' => \Modules\License\Http\Middleware\LicenseValid::class,
        'plan.check' => \Modules\License\Http\Middleware\PlanCheck::class,
        'installation.setup' => \Modules\Installation\Http\Middleware\InstallationCheck::class,
        'isEnrolled' => \Modules\LMS\Http\Middleware\EnsureEnrolled::class,
        'feature' => \App\Http\Middleware\EnforceFeature::class,
        'route.alias' => \App\Http\Middleware\ResolveRouteAlias::class,
    ];
}
