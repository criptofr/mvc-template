<?php

declare(strict_types=1);

require_once 'config.php';
require_once 'bootstrap.php';

spl_autoload_register(function (string $class) {
    $file_path = APP_DIR . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file_path)) {
        require_once $file_path;
    } else {
        die('Error: file does not exit');
    }
});
