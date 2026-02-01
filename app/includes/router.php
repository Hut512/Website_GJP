<?php
/**
 * Simple Router Class
 */

class Router
{
    private array $routes = [];

    /**
     * Register a GET route
     */
    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    /**
     * Register a POST route
     */
    public function post(string $path, string $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    /**
     * Dispatch the request to the appropriate controller
     */
    public function dispatch(string $uri, string $method): void
    {
        // Check if route exists
        if (!isset($this->routes[$method][$uri])) {
            $this->notFound();
            return;
        }

        $handler = $this->routes[$method][$uri];
        [$controllerName, $methodName] = explode('@', $handler);

        // Load and instantiate controller
        $controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            $this->notFound();
            return;
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            $this->notFound();
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $methodName)) {
            $this->notFound();
            return;
        }

        // Call the controller method
        $controller->$methodName();
    }

    /**
     * Handle 404 Not Found
     */
    private function notFound(): void
    {
        http_response_code(404);
        require_once VIEW_PATH . '/errors/404.php';
        exit;
    }
}

/**
 * Helper function to render a view
 */
function view(string $__view, array $__data = []): void
{
    // Set default values for common variables
    $__data = array_merge([
        'error' => '',
        'success' => '',
        'errors' => [],
        'name' => '',
        'email' => '',
    ], $__data);

    extract($__data);
    require VIEW_PATH . '/' . $__view . '.php';
}

/**
 * Helper function to redirect
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Helper function to get asset URL
 */
function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/');
}
