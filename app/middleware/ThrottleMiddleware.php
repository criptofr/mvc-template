<?php

declare(strict_types=1);

namespace app\middleware;

use app\core\Middleware;

class ThrottleMiddleware extends Middleware implements InterfaceMiddleware
{
    private $translations = [];

    public function __construct()
    {
        $lang = getLanguage();
        $this->translations = require_once APP_DIR . "app/lang/{$lang}/middleware/throttle.php";
    }

    public function handle(): void
    {
        $key = 'throttle_' . md5($_SERVER['REMOTE_ADDR'] . $_SERVER['REQUEST_URI']);

        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'count' => 0,
                'time' => time()
            ];
        }

        $_SESSION[$key]['count']++;

        if ($_SESSION[$key]['count'] > ThrottleMiddlewareEntries && time() - $_SESSION[$key]['time'] < ThrottleMiddlewareTime) {
            $this->error($this->translations['message']['error']);
        }

        if (time() - $_SESSION[$key]['time'] > ThrottleMiddlewareTime) {
            $_SESSION[$key] = [
                'count' => 0,
                'time' => time()
            ];
        }
    }
}
