<?php
declare(strict_types=1);

/**
 * Mini-noyau compatible FlightPHP pour exécuter l'architecture MVC sans Composer.
 */
class Flight
{
    /** @var array<string, mixed> */
    private static array $vars = [];

    /** @var array<string, mixed> */
    private static array $viewData = [];

    /** @var array<string, callable> */
    private static array $mapped = [];

    /** @var array<string, array{class: string, params: array<int, mixed>, instance: object|null}> */
    private static array $services = [];

    /** @var array<int, array{method: string, pattern: string, callback: callable|array<int, string>}> */
    private static array $routes = [];

    public static function set(string $key, mixed $value): void
    {
        self::$vars[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$vars[$key] ?? $default;
    }

    public static function map(string $name, callable $callback): void
    {
        self::$mapped[$name] = $callback;
    }

    public static function register(string $name, string $class, array $params = []): void
    {
        self::$services[$name] = [
            'class' => $class,
            'params' => $params,
            'instance' => null,
        ];
    }

    /**
     * @param array<int, mixed> $args
     */
    public static function __callStatic(string $name, array $args): mixed
    {
        if (isset(self::$mapped[$name])) {
            return (self::$mapped[$name])(...$args);
        }

        if (isset(self::$services[$name])) {
            if (self::$services[$name]['instance'] === null) {
                $class = self::$services[$name]['class'];
                $params = self::$services[$name]['params'];
                self::$services[$name]['instance'] = new $class(...$params);
            }

            return self::$services[$name]['instance'];
        }

        throw new BadMethodCallException("Méthode Flight inconnue : {$name}");
    }

    /**
     * @param callable|array<int, string> $callback
     */
    public static function route(string $pattern, callable|array $callback): void
    {
        $method = 'ANY';
        $path = $pattern;

        if (preg_match('/^(GET|POST|PUT|PATCH|DELETE)\s+(.+)$/i', trim($pattern), $matches)) {
            $method = strtoupper($matches[1]);
            $path = $matches[2];
        }

        self::$routes[] = [
            'method' => $method,
            'pattern' => '/' . trim($path, '/'),
            'callback' => $callback,
        ];
    }

    public static function request(): object
    {
        return (object) [
            'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
            'url' => parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/',
            'query' => (object) $_GET,
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function render(string $view, array $data = [], ?string $key = null): void
    {
        $viewsPath = rtrim((string) self::get('flight.views.path', __DIR__ . '/../views'), '/\\');
        $file = $viewsPath . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $view) . '.php';

        if (!file_exists($file)) {
            throw new RuntimeException("Vue introuvable : {$file}");
        }

        extract(array_merge(self::$viewData, $data), EXTR_SKIP);

        ob_start();
        require $file;
        $output = (string) ob_get_clean();

        if ($key !== null) {
            self::$viewData[$key] = $output;
            return;
        }

        echo $output;
    }

    public static function notFound(): void
    {
        http_response_code(404);
        echo '<!doctype html><html lang="fr"><meta charset="utf-8"><title>404 - Page introuvable</title>';
        echo '<body style="font-family:system-ui,sans-serif;padding:48px;background:#F5EFE6;color:#1F1B16">';
        echo '<h1>404 — Page introuvable</h1><p><a href="/">Retour à l\'accueil</a></p></body></html>';
    }

    public static function start(): void
    {
        $requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $normalizedUri = '/' . trim($uriPath, '/');

        foreach (self::$routes as $route) {
            if ($route['method'] !== 'ANY' && $route['method'] !== $requestMethod) {
                continue;
            }

            $regex = preg_replace('/@([a-zA-Z0-9_]+)/', '([^/]+)', $route['pattern']);
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $normalizedUri, $matches)) {
                array_shift($matches);
                self::invokeCallback($route['callback'], $matches);
                return;
            }
        }

        self::notFound();
    }

    /**
     * @param callable|array<int, string> $callback
     * @param array<int, string> $params
     */
    private static function invokeCallback(callable|array $callback, array $params): void
    {
        if (is_array($callback) && count($callback) === 2 && is_string($callback[0])) {
            $controller = new $callback[0]();
            $method = $callback[1];
            $controller->$method(...$params);
            return;
        }

        $callback(...$params);
    }
}
