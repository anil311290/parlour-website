<?php

declare(strict_types=1);

/**
 * Global configuration
 */

return [
    'db' => [
        'driver' => 'Pdo_Mysql',
        'hostname' => 'localhost',
        'database' => 'parlour_db',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
        'driver_options' => [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'UTF8'",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ],
    ],
    'session_config' => [
        'cookie_lifetime' => 60 * 60 * 24, // 24 hours
        'gc_maxlifetime' => 60 * 60 * 24 * 7, // 1 week
        'name' => 'parlour_session',
        'cookie_httponly' => true,
        'cookie_secure' => false, // Set to true in production with HTTPS
        'use_cookies' => true,
    ],
    'session_storage' => [
        'type' => Laminas\Session\Storage\SessionArrayStorage::class,
    ],
    'view_manager' => [
        'display_not_found_reason' => true,
        'display_exceptions' => true,
        'doctype' => 'HTML5',
        'not_found_template' => 'error/404',
        'exception_template' => 'error/index',
        'template_map' => [
            'layout/layout' => __DIR__ . '/../../module/Application/view/layout/layout.phtml',
            'layout/admin' => __DIR__ . '/../../module/Admin/view/layout/admin.phtml',
            'layout/auth' => __DIR__ . '/../../module/Auth/view/layout/auth.phtml',
            'error/404' => __DIR__ . '/../../module/Application/view/error/404.phtml',
            'error/index' => __DIR__ . '/../../module/Application/view/error/index.phtml',
        ],
        'template_path_stack' => [
            __DIR__ . '/../../module/Application/view',
            __DIR__ . '/../../module/Admin/view',
            __DIR__ . '/../../module/Auth/view',
        ],
    ],
    'site' => [
        'name' => 'Glamour Parlour',
        'tagline' => 'Your Beauty, Our Passion',
        'version' => '1.0.0',
    ],
];
