<?php

return [
    'paths' => ['api/*', 'auth/*', 'dashboard', 'orgaos', 'orcamentos*', 'contratos', 'graficos'],
    'allowed_methods' => ['*'],
    'allowed_origins' => explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:5173')),
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
