<?php
namespace App\Core;

class Router {
    private $routes = [];

    public function get($route, $callback) {
        $this->routes['GET'][$this->convertToRegex($route)] = $callback;
    }

    public function post($route, $callback) {
        $this->routes['POST'][$this->convertToRegex($route)] = $callback;
    }

    private function convertToRegex($route) {
        // Convert routes like /projects/{id} to regex
        return '#^' . preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_]+)', $route) . '$#';
    }

    public function dispatch($url, $method) {
        // Clean URL path
        $url = parse_url($url, PHP_URL_PATH);
        $url = rtrim($url, '/');
        if (empty($url)) {
            $url = '/';
        }

        // Check if config file exists. If not, only allow /install paths
        $configFile = __DIR__ . '/../../config/config.php';
        if (!file_exists($configFile) && strpos($url, '/install') !== 0) {
            $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
            $basePath = str_replace('/index.php', '', $scriptName);
            header('Location: ' . $basePath . '/install');
            exit;
        }

        if (!isset($this->routes[$method])) {
            $this->sendNotFound();
            return;
        }

        foreach ($this->routes[$method] as $routeRegex => $callback) {
            if (preg_match($routeRegex, $url, $matches)) {
                // Keep only string keys for named capture groups
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                if (is_array($callback)) {
                    $controllerName = $callback[0];
                    $actionName = $callback[1];
                    $controller = new $controllerName();
                    call_user_func_array([$controller, $actionName], $params);
                } elseif (is_callable($callback)) {
                    call_user_func_array($callback, $params);
                }
                return;
            }
        }

        $this->sendNotFound();
    }

    private function sendNotFound() {
        http_response_code(404);
        echo "404 Page Not Found";
    }
}
