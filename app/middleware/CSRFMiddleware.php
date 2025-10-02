<?php

declare(strict_types=1);

namespace app\middleware;

use app\core\Middleware;

class CSRFMiddleware extends Middleware implements InterfaceMiddleware
{
    private $translations = [];

    public function __construct()
    {
        $lang = getLanguage();
        $this->translations = require_once APP_DIR . "app/lang/{$lang}/middleware/csrf_token.php";
    }

    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $this->error($this->translations['message']['error']);
            }
        }
    }
}
