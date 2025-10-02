<?php

declare(strict_types=1);

namespace app\core;

class Middleware
{
    protected function error(string $message, string $home = ""): void
    {
        echo json_message(false, $message, $home);
        exit;
    }
}
