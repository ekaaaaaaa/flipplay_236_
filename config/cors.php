<?php

return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    // Alamat frontend yang diizinkan, pisahkan dengan koma di .env
    'allowed_origins' => explode(',', env('FRONTEND_URL', 'http://127.0.0.1:5500,http://localhost:5500')),
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
