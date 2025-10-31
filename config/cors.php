<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    // Perbaikan: Hapus URL frontend dari sini, dan pisahkan path dengan koma.
    // Ini hanya berisi path URL di sisi Laravel yang ingin Anda izinkan CORS.
    'paths' => ['api/*', 'sanctum/csrf-cookie'], 

    'allowed_methods' => ['*'],

    // Perbaikan Disarankan: Gunakan domain spesifik frontend Anda 
    // karena 'supports_credentials' adalah true.
    'allowed_origins' => [
        'http://localhost:5173', 
        'http://127.0.0.1:5173',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Benar: Harus true untuk Sanctum
    'supports_credentials' => true, 
];