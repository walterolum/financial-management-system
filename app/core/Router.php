<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    private string $controllerNamespace = 'App\\Controllers';

    public function get(string $path, string $controller, string $action): self
    {
        return $this->addRoute('GET', $path, $controller, $action);
    }

    public function post(string $path, string $controller, string $action): self
    {
        return $this->addRoute('POST', $path, $controller, $action);
    }

    public function put(string $path, string $controller, string $action): self
    {
        return $this->addRoute('PUT', $path, $controller, $action);
    }

    public function delete(string $path, string $controller, string $action): self
    {
        return $this->addRoute('DELETE', $path, $controller, $action);
    }

    public function addRoute(string $method, string $path, string $controller, string $action): self
    {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'path'       => $path,
            'controller' => $controller,
            'action'     => $action,
        ];
        return $this;
    }

    public function dispatch(string $method, string $url): void
    {
        $url = parse_url($url, PHP_URL_PATH);

        // Strip the base URL prefix (e.g., /Agro%20inputs/public) from the request URI
        if (defined('BASE_URL')) {
            $basePath = parse_url(BASE_URL, PHP_URL_PATH);
            $basePath = rawurldecode($basePath);
            $urlDecoded = rawurldecode($url);
            if (str_starts_with($urlDecoded, $basePath)) {
                $url = substr($url, strlen($basePath));
            }
        }

        $url = rtrim($url, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            $params = $this->matchRoute($route['path'], $url);
            if ($params !== false) {
                $controllerClass = $this->controllerNamespace . '\\' . $route['controller'];
                $action = $route['action'];

                if (!class_exists($controllerClass)) {
                    http_response_code(500);
                    echo "Controller class not found: {$controllerClass}";
                    return;
                }

                $controller = new $controllerClass();

                if (!method_exists($controller, $action)) {
                    http_response_code(500);
                    echo "Action method not found: {$controllerClass}@{$action}";
                    return;
                }

                call_user_func_array([$controller, $action], $params);
                return;
            }
        }

        http_response_code(404);
        $errorFile = __DIR__ . '/../views/errors/404.php';
        if (file_exists($errorFile)) {
            include $errorFile;
        } else {
            echo '<!DOCTYPE html><html><head><title>404 Not Found</title></head><body style="font-family:sans-serif;text-align:center;padding:80px;"><h1>404 - Page Not Found</h1><p>The page you requested was not found.</p><a href="/">Go to Dashboard</a></body></html>';
        }
    }

    private function matchRoute(string $routePath, string $url)
    {
        $routePath = rtrim($routePath, '/') ?: '/';
        $url = rtrim($url, '/') ?: '/';

        $routeSegments = explode('/', $routePath);
        $urlSegments = explode('/', $url);

        if (count($routeSegments) !== count($urlSegments)) {
            return false;
        }

        $params = [];

        foreach ($routeSegments as $index => $segment) {
            if (str_starts_with($segment, '{') && str_ends_with($segment, '}')) {
                $paramName = trim($segment, '{}');
                $params[$paramName] = urldecode($urlSegments[$index]);
            } elseif ($segment !== $urlSegments[$index]) {
                return false;
            }
        }

        return array_values($params);
    }
}
