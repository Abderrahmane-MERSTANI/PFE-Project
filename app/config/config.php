<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'mesvols',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'flights_api' => [
        'provider' => 'aviationstack',
        'base_url' => 'http://api.aviationstack.com/v1',
        'access_key' => '',
        'enabled' => false,
        'limit' => 20,
        'price_per_minute' => 1.9,
        'airport_lookup' => true,
        'fallback_to_db' => true,
    ],
];
