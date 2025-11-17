<?php
return [
    'db' => [
        'dsn' => 'mysql:host=128.0.0.1;dbname=apiphp;charset=utf8mb4',
        'user' => 'root',
        'pass' => ''
    ],
    'app' => [
        'env' => 'local',
        'base_url' => 'http://localhost/api_php_native_cinta/public',
        'jwt_secret' => 'CHANGE_ME_to_a_log_random_secret_>=32_chars',
        'allowed_origins' => ['http://localhost:3000', 'http://localhost']
    ]
];
