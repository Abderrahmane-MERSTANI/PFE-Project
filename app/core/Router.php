<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $path, string $handler): void
    {
        $this->map('GET', $path, $handler);
    }

    public function post(string $path, string $handler): void
    {
        $this->map('POST', $path, $handler);
    }

    private function map(string $method, string $path, string $handler): void
    {
        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }

        $this->routes[$method][$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalizePath($uri);
        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            View::render('errors/404', [
                'pageTitle' => 'Page introuvable',
            ]);
            return;
        }

        [$controllerName, $action] = explode('@', $handler);
        if (!class_exists($controllerName)) {
            http_response_code(500);
            echo 'Controller not found.';
            return;
        }

        $controller = new $controllerName();
        if (!method_exists($controller, $action)) {
            http_response_code(500);
            echo 'Action not found.';
            return;
        }

        $controller->{$action}();
    }

    private function normalizePath(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        if ($base !== '' && $base !== '.' && strpos($path, $base) === 0) {
            $path = substr($path, strlen($base));
        }

        $path = '/' . trim($path, '/');
        return $path === '//' ? '/' : $path;
    }
}
