<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array|callable $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array|callable $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    public function add(string $method, string $path, array|callable $handler, array $middleware = []): void
    {
        $normalized = '/' . trim($path, '/');
        if ($normalized === '//') {
            $normalized = '/';
        }
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $normalized);
        $regex = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $normalized,
            'regex' => $regex,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(): void
    {
        $method = Request::method();
        $path = Request::path();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (preg_match($route['regex'], $path, $matches)) {
                $params = [];
                foreach ($matches as $k => $v) {
                    if (is_string($k)) {
                        $params[$k] = $v;
                    }
                }

                foreach ($route['middleware'] as $mw) {
                    $this->runMiddleware($mw);
                }

                $handler = $route['handler'];
                if (is_array($handler)) {
                    [$class, $action] = $handler;
                    $controller = new $class();
                    $controller->$action($params);
                    return;
                }
                call_user_func($handler, $params);
                return;
            }
        }

        if (Request::expectsJson()) {
            Response::json(['error' => 'Endpoint not found'], 404);
        }
        Response::abort(404, 'The page you are looking for does not exist.');
    }

    private function runMiddleware(string $mw): void
    {
        switch ($mw) {
            case 'auth':
                if (!Auth::check()) {
                    if (Request::expectsJson()) {
                        Response::json(['error' => 'Authentication required'], 401);
                    }
                    flash('error', 'Please sign in to access the panel.');
                    Response::redirect('/panel');
                }
                break;
            case 'admin':
                if (!Auth::check()) {
                    Response::redirect('/panel');
                }
                if (!Auth::isAdmin()) {
                    if (Request::expectsJson()) {
                        Response::json(['error' => 'Agency Admin access required'], 403);
                    }
                    Response::abort(403, 'Agency Admin permission required.');
                }
                break;
            case 'csrf':
                Csrf::enforce(Request::expectsJson());
                break;
            case 'guest':
                if (Auth::check()) {
                    Response::redirect('/panel/dashboard');
                }
                break;
        }
    }
}
