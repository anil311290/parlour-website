<?php

declare(strict_types=1);

/**
 * Application configuration
 */

return [
    'modules' => [
        'Laminas\Mail',
        'Laminas\Hydrator',
        'Laminas\Router',
        'Laminas\Validator',
        'Laminas\Session',
        'Laminas\Db',
        'Laminas\Form',
        'Laminas\InputFilter',
        'Laminas\Filter',
        'Laminas\Paginator',
        'Laminas\Cache',
        'Laminas\Mvc\Plugin\FlashMessenger',
        'Laminas\Cache\Storage\Adapter\Filesystem',
        'Application',
        'Auth',
        'Admin',
    ],
    'module_listener_options' => [
        'module_paths' => [
            './module',
            './vendor',
        ],
        'config_glob_paths' => [
            realpath(__DIR__) . '/autoload/{{,*.}global,{,*.}local}.php',
        ],
        'config_cache_enabled' => false,
        'config_cache_key' => 'application.config.cache',
        'module_map_cache_enabled' => false,
        'module_map_cache_key' => 'application.module.cache',
        'cache_dir' => 'data/cache/',
    ],
];
