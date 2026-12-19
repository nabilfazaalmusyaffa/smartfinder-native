<?php
/**
 * Router sederhana: mencocokkan method + path ke handler.
 * Path dinamis memakai kurung kurawal, contoh: /partners/{user}.
 * Nama route (untuk url()/route()) didaftarkan lewat argumen ketiga.
 */

class Router
{
    private static array $routes = [];
    private static array $names = [];

    public static function get(string $path, callable|array $handler, ?string $name = null): void
    {
        self::add('GET', $path, $handler, $name);
    }

    public static function post(string $path, callable|array $handler, ?string $name = null): void
    {
        self::add('POST', $path, $handler, $name);
    }

    public static function patch(string $path, callable|array $handler, ?string $name = null): void
    {
        self::add('PATCH', $path, $handler, $name);
    }

    public static function delete(string $path, callable|array $handler, ?string $name = null): void
    {
        self::add('DELETE', $path, $handler, $name);
    }

    private static function add(string $method, string $path, callable|array $handler, ?string $name): void
    {
        $regex = preg_replace('#\{([a-zA-Z_]+)\}#', '(?P<$1>[^/]+)', rtrim($path, '/') ?: '/');
        self::$routes[] = [
            'method'  => $method,
            'path'    => rtrim($path, '/') ?: '/',
            'regex'   => '#^' . $regex . '$#',
            'handler' => $handler,
        ];

        if ($name) {
            self::$names[$name] = rtrim($path, '/') ?: '/';
        }
    }

    /** Bangun URL dari nama route. */
    public static function named(string $name, array $params = []): string
    {
        if (!isset(self::$names[$name])) {
            return '/';
        }

        $path = self::$names[$name];

        // Parameter posisional: isi placeholder sesuai urutan kemunculannya.
        $positional = array_values(array_filter($params, 'is_int', ARRAY_FILTER_USE_KEY));
        if ($positional) {
            $path = preg_replace_callback('#\{([a-zA-Z_]+)\}#', function ($m) use (&$positional) {
                return (string) array_shift($positional);
            }, $path, 1);
            if (!$positional) {
                return $path;
            }
        }

        foreach ($params as $key => $value) {
            if (is_int($key)) {
                continue;
            }
            $path = str_replace('{' . $key . '}', (string) $value, $path);
        }

        return $path;
    }

    /** Cari route yang cocok, lalu panggil handler-nya. */
    public static function dispatch(string $method, string $uri): void
    {
        $uri = rtrim(parse_url($uri, PHP_URL_PATH) ?: '/', '/');
        $uri = $uri === '' ? '/' : $uri;

        // Method override untuk form HTML: <input name="_method" value="PATCH">
        if ($method === 'POST' && isset($_POST['_method'])) {
            $override = strtoupper((string) $_POST['_method']);
            if (in_array($override, ['PATCH', 'PUT', 'DELETE'], true)) {
                $method = $override;
            }
        }

        $allowedOther = false;

        foreach (self::$routes as $route) {
            if (!preg_match($route['regex'], $uri, $matches)) {
                continue;
            }

            if ($route['method'] !== $method) {
                $allowedOther = true;
                continue;
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $handler = $route['handler'];

            if (is_array($handler)) {
                [$class, $action] = $handler;
                $controller = new $class();
                $controller->{$action}($params);
            } else {
                $handler($params);
            }

            return;
        }

        http_response_code($allowedOther ? 405 : 404);
        View::render('errors.404', ['kode' => '404', 'title' => 'Halaman tidak ditemukan']);
    }
}
