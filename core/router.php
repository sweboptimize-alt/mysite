<?php
// core/router.php

class Router {
    private $routes = [];

    public function addRoute($method, $pattern, $callback) {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'callback' => $callback
        ];
    }

    public function handleRequest() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove the base path (assuming it's running from root)
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        if (strpos($requestUri, $basePath) === 0) {
            $requestUri = substr($requestUri, strlen($basePath));
        }
        
        // Normalize the URI
        $requestUri = '/' . ltrim($requestUri, '/');
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }
            
            // Convert route pattern to regex
            $pattern = preg_quote($route['pattern'], '/');
            // Handle named parameters like {id}, {name}, etc.
            $pattern = preg_replace('/\{([^\/]+)\}/', '([^\/]+)', $pattern);
            $pattern = '/^' . $pattern . '$/';
            
            if (preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches); // Remove full match
                return call_user_func_array($route['callback'], $matches);
            }
        }
        
        // If no route matches, return 404
        http_response_code(404);
        echo "404 - Page not found";
    }
}