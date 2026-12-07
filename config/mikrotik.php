<?php

return [
    'host' => env('MIKROTIK_HOST', '192.168.88.1'),
    'port' => (int) env('MIKROTIK_API_PORT', 8728),
    'username' => env('MIKROTIK_USERNAME', 'apiuser'),
    'password' => env('MIKROTIK_PASSWORD', ''),
    'timeout' => (int) env('MIKROTIK_TIMEOUT', 10),
];
