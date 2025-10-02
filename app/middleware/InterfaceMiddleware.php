<?php

declare(strict_types=1);

namespace app\middleware;

interface InterfaceMiddleware
{
    public function handle(): void;
}
