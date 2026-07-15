<?php

if (!function_exists('d')) {
    function d(mixed $data): void
    {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        die();
    }
}

if (!function_exists('dd')) {
    function dd(mixed $data): void
    {
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
        die();
    }
}

if (!function_exists('e')) {
    function e(?string $string): void
    {
        echo htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path = ''): string
    {
        return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): void
    {
        echo '<input type="hidden" name="_token" value="' . htmlspecialchars(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            \App\Core\Session::start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('old')) {
    function old(string $key, string $default = ''): string
    {
        $old = $_SESSION['old_input'] ?? [];
        return $old[$key] ?? $default;
    }
}

if (!class_exists('Helper', false)) {
    class_alias('App\\Core\\Helper', 'Helper');
}
if (!class_exists('Session', false)) {
    class_alias('App\\Core\\Session', 'Session');
}
if (!class_exists('Auth', false)) {
    class_alias('App\\Core\\Auth', 'Auth');
}
