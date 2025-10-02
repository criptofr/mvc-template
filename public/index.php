<?php

declare(strict_types=1);

require_once '../app/inc/autoload.php';

use app\core\Router;

session_set_cookie_params([
    'lifetime' => 3600,
    'path' => '/',
    'domain' => APP_DOMAIN,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Strict'
]);

session_start();

// Change to 'production' when deploying
if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'development');
}

// Error reporting
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    // Exclude only NOTICE and DEPRECATED errors
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
    ini_set('display_errors', 0);
}

// Get the routes
$routes = require_once APP_DIR . 'app/inc/routes.php';

// Initialize router and handle request
try {
    $router = new Router();
    $router->loadRoutes($routes);
    $router->dispatch();
    pretiffy($router);
} catch (Exception $e) {
    if (ENVIRONMENT === 'development') {
        echo "Error: " . $e->getMessage();
        pretiffy($e->getTraceAsString());
    } else {
        error_log("Application error: " . $e->getMessage());
        http_response_code(500);
        if (file_exists(APP_DIR . 'app/view/error/500.php')) {
            require APP_DIR . 'app/view/error/500.php';
        } else {
            echo "An error occurred. Please try again later.";
        }
    }
    exit;
}
