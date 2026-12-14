<?php

/**
 * Registra les rutes i envia cada petició al controlador corresponent.
 */
class Router
{
    private $staticRoutes = [];
    private $dynamicRoutes = [];
    private static $basePath = '';

    /**
     * Calcula automàticament la carpeta on està instal·lada l'aplicació.
     */
    public function __construct()
    {
        $scriptName = rawurldecode(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $directory = str_replace('\\', '/', dirname($scriptName));
        self::$basePath = ($directory === '/' || $directory === '.') ? '' : rtrim($directory, '/');
    }

    /**
     * Afegeix una ruta. Les rutes fixes es proven abans que les dinàmiques.
     */
    public function addRoute(string $method, string $path, string $controller, string $action): void
    {
        $route = [
            'method' => strtoupper($method),
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
        ];

        if (preg_match('/\{[^}]+\}/', $path) === 1) {
            $this->dynamicRoutes[] = $route;
        } else {
            $this->staticRoutes[] = $route;
        }
    }

    /**
     * Construeix un enllaç que respecta la carpeta base de l'aplicació.
     */
    public static function url(string $path = '/'): string
    {
        $path = '/' . ltrim($path, '/');

        return self::$basePath . $path;
    }

    /**
     * Busca la ruta actual i executa l'acció del controlador.
     */
    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $requestPath = rawurldecode(is_string($requestPath) ? $requestPath : '/');

        if (self::$basePath !== '') {
            if ($requestPath === self::$basePath) {
                $requestPath = '/';
            } elseif (strpos($requestPath, self::$basePath . '/') === 0) {
                $requestPath = substr($requestPath, strlen(self::$basePath));
            } else {
                $this->notFound();
                return;
            }
        }

        foreach (array_merge($this->staticRoutes, $this->dynamicRoutes) as $route) {
            $params = $this->matchRoute($route['path'], $requestPath);

            if ($route['method'] !== $method || $params === null) {
                continue;
            }

            $controllerName = $route['controller'];
            $controller = new $controllerName();
            $action = $route['action'];

            if (!is_callable([$controller, $action])) {
                $this->notFound();
                return;
            }

            $controller->$action(...$params);
            return;
        }

        $this->notFound();
    }

    /**
     * Compara els segments i retorna els valors dels paràmetres dinàmics.
     */
    private function matchRoute(string $routePath, string $requestPath): ?array
    {
        $routeSegments = $routePath === '/' ? [] : explode('/', ltrim($routePath, '/'));
        $requestSegments = $requestPath === '/' ? [] : explode('/', ltrim($requestPath, '/'));

        if (count($routeSegments) !== count($requestSegments)) {
            return null;
        }

        $params = [];

        foreach ($routeSegments as $index => $segment) {
            if (preg_match('/^\{[a-zA-Z_][a-zA-Z0-9_]*\}$/', $segment) === 1) {
                $params[] = $requestSegments[$index];
            } elseif ($segment !== $requestSegments[$index]) {
                return null;
            }
        }

        return $params;
    }

    /**
     * Mostra la pàgina 404 per a una ruta no registrada.
     */
    private function notFound(): void
    {
        (new HomeController())->notFound();
    }
}