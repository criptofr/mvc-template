<?php

declare(strict_types=1);

namespace app\core;

use Exception;

class Router
{
    private $routes = [];
    protected $controllerInstance;
    protected $method = 'index';
    protected $params = [];

    public function loadRoutes(array $routes): void
    {
        $this->routes = $routes;
    }

    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        if ($requestUri === false) {
            $requestUri = '/';
        }
        // Normalize path
        $requestUri = normalizePath($requestUri);

        // Try to find a matching route
        foreach ($this->routes as $route) {
            // Check if method matches
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            // Check for exact match or parameterized route
            if ($this->matchRoute($route['path'], $requestUri)) {
                try {
                    $this->executeRoute($route, $requestUri);
                } catch (Exception $e) {
                    $this->handleNotFound();
                }
                return;
            }
        }

        // No route found
        $this->handleNotFound();
    }

    private function matchRoute(string $routePath, string $requestUri): bool
    {
        // Exact match
        if ($routePath === $requestUri) {
            return true;
        }

        // Parameterized route match (e.g., /course/{id})
        if (strpos($routePath, '{') !== false) {
            $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $routePath);
            $pattern = "#^{$pattern}$#";

            return (bool)preg_match($pattern, $requestUri);
        }

        return false;
    }

    private function executeRoute(array $route, string $requestUri): void
    {
        // Set language
        setLanguage();

        // Extract parameters from parameterized routes
        $params = [];
        if (strpos($route['path'], '{') !== false) {
            $params = $this->extractParams($route['path'], $requestUri);
        }

        // Instantiate controller and call action
        $controllerName = "app\\controller\\" . $route['controller'] . "Controller";
        $actionName = $route['action'];

        if (!class_exists($controllerName)) {
            throw new Exception("Controller class {$controllerName} not found");
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $actionName)) {
            throw new Exception("Method {$actionName} not found in controller {$controllerName}");
        }

        // Apply middleware
        $this->applyMiddleware(
            $controller->getMiddleware(),
            $controller->getMiddlewareMethods()
        );

        // Call the action with parameters
        call_user_func_array([$controller, $actionName], $params);
    }

    private function extractParams(string $routePath, string $requestUri): array
    {
        $params = [];

        // Split both paths
        $routeParts = explode('/', trim($routePath, '/'));
        $requestParts = explode('/', trim($requestUri, '/'));

        if (count($routeParts) !== count($requestParts)) {
            return $params;
        }

        foreach ($routeParts as $index => $routePart) {
            if (isset($requestParts[$index]) && preg_match('/^{[^}]+}$/', $routePart)) {
                // This is a parameter, extract the value
                $paramName = trim($routePart, '{}');
                $params[$paramName] = $requestParts[$index];
            }
        }

        return $params;
    }

    protected function applyMiddleware(array $middlewares, array $middlewareMethods): void
    {
        // Apply controller-wide middleware
        foreach ($middlewares as $middleware) {
            $this->executeMiddleware($middleware);
        }

        // Apply method-specific middleware
        if (isset($middlewareMethods[$this->method])) {
            foreach ($middlewareMethods[$this->method] as $middleware) {
                $this->executeMiddleware($middleware);
            }
        }
    }

    protected function executeMiddleware($middleware): void
    {
        $middlewareClass = "app\\middleware\\" . $middleware;
        if (class_exists($middlewareClass)) {
            (new $middlewareClass())->handle();
        } else {
            throw new \Exception("Middleware {$middleware} not found.");
        }
    }

    private function handleNotFound(): void
    {
        try {
            http_response_code(404);
            $file_path = APP_DIR . 'app/view/error/404.php';
            if (file_exists($file_path)) {
                require_once $file_path;
            }
        } catch (Exception $e) {
            echo "An error occurred. Please try again later.";
        }

        exit;
    }
}
