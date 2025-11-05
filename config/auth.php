<?php
//config/auth.php

// Quick notes:
// - 'defaults.guard' is the guard used by the auth middleware when no guard is specified.
// - A "guard" defines how users are authenticated for each request (session driver here).
// - A "provider" maps that guard to an Eloquent model (User or Patient).
// - "Remember me" sets a persistent recaller cookie (separate from the session cookie).
//   Session cookie lifetime is in config/session.php; remember-me behavior is handled by the auth/recaller cookie.
return [
    'defaults' => [
        'guard' => 'web', // you can keep this as `web` for the default login
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        'patient' => [
            'driver'   => 'session',
            'provider' => 'patients',
        ],

    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
         'patients' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Patient::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],
];
