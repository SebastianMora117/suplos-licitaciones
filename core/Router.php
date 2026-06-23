<?php
class Router
{
    private array $routes = [];

    public function get(string $path, $handler): void  { $this->routes['GET'][$path]  = $handler; }
    public function post(string $path, $handler): void { $this->routes['POST'][$path] = $handler; }

    public function resolve(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $base = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
        $path = '/' . ltrim(substr($path, strlen($base)), '/');
        $path = ($path === '') ? '/' : $path;

        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            echo json_encode(['error' => 'Ruta no encontrada']);
            return;
        }

        if (is_array($handler)) {
            [$class, $action] = $handler;
            (new $class())->$action();
        } else {
            call_user_func($handler);
        }
    }
}