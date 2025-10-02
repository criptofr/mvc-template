<?php

// Define application constants if not already defined
if (!defined('APP_DOMAIN')) {
    define('APP_DOMAIN', explode(':', $_SERVER['HTTP_HOST'])[0]);
}

if (!defined('APP_DIR')) {
    define('APP_DIR', dirname(dirname(__DIR__)) . '/');
}

if (!defined('APP_NAME')) {
    define('APP_NAME', "MVC Template");
}

if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'development');
}

// Database config
if (!defined('DB_HOST')) {
    define('DB_HOST', "localhost");
}
if (!defined('DB_NAME')) {
    define('DB_NAME', "test");
}
if (!defined('DB_USER')) {
    define('DB_USER', "user_test");
}
if (!defined('DB_PASS')) {
    define('DB_PASS', "Test_123!");
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', "utf8mb4");
}

// App languages
if (!defined('APP_LANGUAGES')) {
    define('APP_LANGUAGES', [
        'en',
        'fr'
    ]);
}

// Throttle middleware configuration
define('ThrottleMiddlewareEntries', 5);     // number of login tentatives
define('ThrottleMiddlewareTime', 60);       // duration (1 minute) before locking user