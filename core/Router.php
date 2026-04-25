<?php

class Router {
    private $controllersPath;

    public function __construct() {
        $this->controllersPath = __DIR__ . '/../app/controllers/';
    }

    public function dispatch() {
        $url = $_GET['url'] ?? 'auth/login';
        $url = rtrim($url, '/');
        $parts = explode('/', $url);

        $controllerName = ucfirst($parts[0]) . 'Controller';
        $method = $parts[1] ?? 'index';
        $params = array_slice($parts, 2);

        $controllerFile = $this->controllersPath . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "Page non trouvée";
            return;
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            http_response_code(404);
            echo "Contrôleur non trouvé";
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            http_response_code(404);
            echo "Méthode non trouvée";
            return;
        }

        call_user_func_array([$controller, $method], $params);
    }
}
