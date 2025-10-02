<?php

declare(strict_types=1);

namespace app\core;

class Controller
{
    // Middleware for all the actions
    protected $middlewares = [];

    // Middleware for specific action
    protected $middlewareMethods = [];

    protected function _403(): void
    {
        $this->view('error/403');
    }

    protected function _404(): void
    {
        $this->view('error/404');
    }

    protected function view(string $page, string $ext = '.php'): void
    {
        $file_path = APP_DIR . "app/view/{$page}{$ext}";
        if (file_exists($file_path)) {
            require_once $file_path;
            exit;
        } else {
            $this->_404();
        }
    }

    protected function addMiddleware(string $middleware, array $methods = []): void
    {
        if (empty($methods)) {
            $this->middlewares[] = $middleware;
        } else {
            foreach ($methods as $method) {
                $this->middlewareMethods[$method][] = $middleware;
            }
        }
    }

    public function getMiddleware(): array
    {
        return $this->middlewares;
    }

    public function getMiddlewareMethods(): array
    {
        return $this->middlewareMethods;
    }
}
