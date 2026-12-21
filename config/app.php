<?php
/**
 * Application Configuration
 */

return [
    'name' => 'Teacher Management System',
    'version' => '1.0.0',
    'timezone' => 'UTC',
    'base_url' => getenv('BASE_URL') ?: 'http://localhost/teacher-management-system',
    'session' => [
        'lifetime' => 7200, // 2 hours
        'secure' => false, // Set to true in production with HTTPS
        'httponly' => true,
        'samesite' => 'Lax'
    ],
    'pagination' => [
        'per_page' => 10
    ]
];
