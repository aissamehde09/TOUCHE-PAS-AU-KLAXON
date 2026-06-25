<?php
declare(strict_types=1);
namespace App\Core;
use App\Middleware\Middleware;

/** Routeur HTTP minimal avec paramètres et middlewares. */
final class Router
{
    /** @var list<array{method:string,pattern:string,handler:callable,middleware:list<class-string<Middleware>>}> */
    private array $routes = [];

    /** @param list<class-string<Middleware>> $middleware */
    public function get(string $path, callable $handler, array $middleware = []): void { $this->add('GET', $path, $handler, $middleware); }

    /** @param list<class-string<Middleware>> $middleware */
    public function post(string $path, callable $handler, array $middleware = []): void { $this->add('POST', $path, $handler, $middleware); }

    /** @param list<class-string<Middleware>> $middleware */
    private function add(string $method, string $path, callable $handler, array $middleware): void
    {
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?<$1>[^/]+)', $path);
        $this->routes[] = ['method' => $method, 'pattern' => '#^' . $regex . '$#', 'handler' => $handler, 'middleware' => $middleware];
    }

    /** Exécute la route correspondant à la requête courante. */
    public function dispatch(string $method, string $uri): void
    {
        $path = rawurldecode((string) parse_url($uri, PHP_URL_PATH));
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || preg_match($route['pattern'], $path, $matches) !== 1) { continue; }
            foreach ($route['middleware'] as $middleware) { (new $middleware())->handle(); }
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            ($route['handler'])(...array_values($params));
            return;
        }
        http_response_code(404);
        View::render('errors/404', ['title' => 'Page introuvable']);
    }
}
