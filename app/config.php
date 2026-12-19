<?php
/**
 * Konfigurasi aplikasi SmartFinder (PHP native, tanpa framework).
 */

return [
    'app' => [
        'name'  => 'Smart Finder',
        'url'   => getenv('APP_URL') ?: 'http://127.0.0.1:8100',
        'debug' => true,
    ],

    'database' => [
        'host'     => getenv('DB_HOST') ?: '127.0.0.1',
        'port'     => getenv('DB_PORT') ?: '3310',
        'name'     => getenv('DB_NAME') ?: 'smartfinder',
        'user'     => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
        'charset'  => 'utf8mb4',
    ],

    'session' => [
        'name'     => 'SMARTFINDER_SESS',
        'lifetime' => 60 * 60 * 4, // 4 jam
    ],
];
