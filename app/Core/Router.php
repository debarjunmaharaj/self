<?php
namespace App\Core;

class Router {
    private $routes = [];

    public function get($path, $handler) {
        $this->addRoute('GET', $path, $handler);
    }

    public function post($path, $handler) {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->normalizePath($path),
            'handler' => $handler,
        ];
    }

    public function dispatch($url, $method) {
        $path = $this->normalizePath(parse_url($url, PHP_URL_PATH) ?: '/');
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $params = [];
            if ($this->matches($route['path'], $path, $params)) {
                return $this->runHandler($route['handler'], $params);
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }

    private function matches($routePath, $requestPath, &$params) {
        $pattern = preg_replace_callback('/\{([A-Za-z_][A-Za-z0-9_]*)\}/', function ($match) {
            return '(?P<' . $match[1] . '>[^/]+)';
        }, preg_quote($routePath, '#'));

        $pattern = preg_replace('/\\\\\{([A-Za-z_][A-Za-z0-9_]*)\\\\\}/', '(?P<$1>[^/]+)', $pattern);

        if (!preg_match('#^' . $pattern . '$#', $requestPath, $matches)) {
            return false;
        }

        foreach ($matches as $key => $value) {
            if (!is_int($key)) {
                $params[] = $value;
            }
        }

        return true;
    }

    private function runHandler($handler, array $params) {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }

        if (!is_array($handler) || count($handler) !== 2) {
            throw new \InvalidArgumentException('Invalid route handler.');
        }

        [$controllerClass, $action] = $handler;

        if (!class_exists($controllerClass)) {
            throw new \RuntimeException("Controller {$controllerClass} not found.");
        }

        $controller = new $controllerClass();
        if (!method_exists($controller, $action)) {
            throw new \RuntimeException("Action {$action} not found on {$controllerClass}.");
        }

        return call_user_func_array([$controller, $action], $params);
    }

    private function normalizePath($path) {
        $path = '/' . ltrim($path, '/');
        $path = rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }
}
