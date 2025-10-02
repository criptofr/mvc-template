<?php

declare(strict_types=1);

namespace app\middleware;

use app\core\Middleware;

class AuthMiddleware extends Middleware implements InterfaceMiddleware
{
    private $translations = [];

    public function __construct()
    {
        $lang = getLanguage();
        $this->translations = require_once APP_DIR . "app/lang/{$lang}/middleware/auth.php";
    }

    public function handle(): void
    {
        // Check method
        if ($_SERVER['REQUEST_METHOD'] != 'GET') {
            $this->error($this->translations['message']['denied']);
        }

        // Check session/cookie
        if (!isset($_SESSION['user_id'])) {
            $this->error($this->translations['message']['denied']);
        }

        // Check if user exists in the database

        // Check if user is online
    }
}
