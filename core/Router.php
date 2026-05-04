<?php
class Router {
    private $routes = [];

    public function post($path, $controller, $method) {
        $this->routes['POST'][$path] = [$controller, $method];
    }

    public function get($path, $controller, $method) {
        $this->routes['GET'][$path] = [$controller, $method];
    }

    public function resolve() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            die(json_encode(['error' => 'Route not found']));
        }

        [$controller, $action] = $this->routes[$method][$path];

        require_once APP_PATH . "/app/Controllers/{$controller}.php";
        $ctrl = new $controller();
        $ctrl->$action();
    }
}