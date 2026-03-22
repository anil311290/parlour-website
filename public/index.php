<?php

declare(strict_types=1);

/**
 * Parlour Management System
 * Entry point for the application
 */

chdir(dirname(__DIR__));

// Decline static file requests back to the PHP built-in webserver
if (php_sapi_name() === 'cli-server') {
    $path = realpath(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if (is_string($path) && __FILE__ !== $path && is_file($path)) {
        return false;
    }
    unset($path);
}

// Composer autoloading
include __DIR__ . '/../vendor/autoload.php';

// Fix base path when accessed without /public in URL
// When root .htaccess rewrites to public/index.php, SCRIPT_NAME and PHP_SELF
// contain /public — strip it so Laminas computes the correct basePath
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
if (str_contains($scriptName, '/public/index.php')) {
    $_SERVER['SCRIPT_NAME'] = str_replace('/public/index.php', '/index.php', $scriptName);
}
$phpSelf = $_SERVER['PHP_SELF'] ?? '';
if (str_contains($phpSelf, '/public/index.php')) {
    $_SERVER['PHP_SELF'] = str_replace('/public/index.php', '/index.php', $phpSelf);
}

if (! class_exists(\Laminas\Loader\AutoloaderFactory::class)) {
    throw new RuntimeException(
        'Unable to load Laminas. Run `composer install`.'
    );
}

// Run the application
$container = require __DIR__ . '/../config/container.php';
$app = $container->get('Application');
$app->run();
