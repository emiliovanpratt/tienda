<?php

namespace Core;

class Router
{
    private array $routes = [];
    private array $namedRoutes = [];

    public function get(string $uri, $callback, ?string $name = null): void
    {
        $uri = trim($uri, '/');
        $this->routes['GET'][$uri] = $callback;

        if ($name) {
            $this->namedRoutes[$name] = $uri;
        }
    }

    public function post(string $uri, $callback, ?string $name = null): void
    {
        $uri = trim($uri, '/');
        $this->routes['POST'][$uri] = $callback;

        if ($name) {
            $this->namedRoutes[$name] = $uri;
        }
    }

    public function dispatch(string $requestUri, ?string $method = null): void
    {
        $uri = trim(parse_url($requestUri, PHP_URL_PATH), '/');
        $method = $method ?? $_SERVER['REQUEST_METHOD'];

        if (!isset($this->routes[$method])) {
            http_response_code(405);
            echo "Método no permitido";
            return;
        }

        foreach ($this->routes[$method] as $route => $callback) {
            $pattern = preg_replace('#:[a-zA-Z0-9_]+#', '([a-zA-Z0-9_]+)', $route);

            if (preg_match("#^$pattern$#", $uri, $matches)) {
                $params = array_slice($matches, 1);

                if (is_callable($callback)) {
                    $response = $callback(...$params);
                } elseif (is_array($callback)) {
                    [$controller, $action] = $callback;
                    $instance = new $controller;
                    $response = $instance->$action(...$params);
                }

                if (is_array($response) || is_object($response)) {
                    header('Content-Type: application/json');
                    echo json_encode($response);
                } else {
                    echo $response;
                }
                return;
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }

    public function route(string $name, array $params = []): string
    {
        if (!isset($this->namedRoutes[$name])) {
            throw new \Exception("Ruta con nombre '{$name}' no encontrada.");
        }

        $uri = $this->namedRoutes[$name];

        foreach ($params as $key => $value) {
            $uri = str_replace(":{$key}", $value, $uri);
        }

        return '/' . ltrim($uri, '/');
    }
}
