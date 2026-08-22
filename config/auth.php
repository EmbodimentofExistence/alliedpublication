<?php

return [
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'public_users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'public_users',
        ],
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    'providers' => [
        'public_users' => [
            'driver' => 'eloquent',
            'model' => App\Models\PublicUser::class,
        ],
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\AdminUser::class,
        ],
    ],

    'passwords' => [
        'public_users' => [
            'provider' => 'public_users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
