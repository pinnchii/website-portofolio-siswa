<?php

return [
    // Dua guard terpisah: siswa & admin (sesuai kebutuhan "Login Admin & Siswa")
    'defaults' => ['guard' => 'siswa', 'passwords' => 'siswa'],

    'guards' => [
        'siswa' => ['driver' => 'session', 'provider' => 'siswa'],
        'admin' => ['driver' => 'session', 'provider' => 'admin'],
    ],

    'providers' => [
        'siswa' => ['driver' => 'eloquent', 'model' => App\Models\Siswa::class],
        'admin' => ['driver' => 'eloquent', 'model' => App\Models\Admin::class],
    ],

    'passwords' => [
        'siswa' => ['provider' => 'siswa', 'table' => 'password_reset_tokens', 'expire' => 60, 'throttle' => 60],
        'admin' => ['provider' => 'admin', 'table' => 'password_reset_tokens', 'expire' => 60, 'throttle' => 60],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),
];
