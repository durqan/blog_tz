<?php
class Router {
    private $routes = [];
    private $smarty;
    
    public function __construct($smarty) {
        $this->smarty = $smarty;
    }
    
    public function add($method, $path, $handler) {
        $pattern = $this->convertPathToRegex($path);
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'handler' => $handler
        ];
        return $this;
    }
    
    public function get($path, $handler) {
        return $this->add('GET', $path, $handler);
    }
    
    private function convertPathToRegex($path) {
        $pattern = preg_replace('/\{id\}/', '(\d+)', $path);
        $pattern = preg_replace('/\{slug\}/', '([a-z0-9-]+)', $pattern);
        $pattern = preg_replace('/\{[a-z]+\}/', '([^/]+)', $pattern);
        return '#^' . $pattern . '$#';
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $requestPath = rtrim($requestPath, '/');

        if ($requestPath === '') {
            $requestPath = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $requestPath, $matches)) {
                array_shift($matches);
                list($controllerClass, $action) = explode('@', $route['handler']);
                $controller = new $controllerClass($this->smarty);
                return call_user_func_array([$controller, $action], $matches);
            }
        }

        http_response_code(404);
        $this->smarty->display('404.tpl');
    }
}
