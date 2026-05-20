<?php

return [
    'license_key' => env('LICENSE_KEY'),
    'grace_period_days' => env('LICENSE_GRACE_PERIOD_DAYS', 7),
    'cache_minutes' => env('LICENSE_CACHE_MINUTES', 10080),
    'signature_verification' => env('LICENSE_SIGNATURE_VERIFICATION', true),
    // Public key can be provided directly via env (PEM string) or via a path
    'public_key' => env('LICENSE_PUBLIC_KEY'),
    'public_key_path' => env('LICENSE_PUBLIC_KEY_PATH'),
    'free_limits' => [
        'students' => 50,
        'tutors' => 1,
        'classes' => 5,
        'modules_per_class' => 3,
    ],
];