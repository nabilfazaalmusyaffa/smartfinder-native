<?php
/**
 * Session + flash message + CSRF token, dibungkus dalam class statis.
 * Memakai session bawaan PHP (file based), bukan session driver framework.
 */

class Session
{
    public static function start(array $config): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_name($config['name']);
        session_set_cookie_params([
            'lifetime' => $config['lifetime'],
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        // Pindahkan flash message lama ke "old", buang yang sudah kedaluwarsa.
        $_SESSION['_flash_old'] = $_SESSION['_flash'] ?? [];
        $_SESSION['_flash'] = [];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string|array $keys): void
    {
        foreach ((array) $keys as $key) {
            unset($_SESSION[$key]);
        }
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    // ── Flash message (bertahan hanya untuk satu request berikutnya) ──────────
    public static function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public static function getFlash(string $key, mixed $default = null): mixed
    {
        return $_SESSION['_flash'][$key] ?? $default;
    }

    public static function hasFlash(string $key): bool
    {
        return isset($_SESSION['_flash'][$key]);
    }

    // ── Error validasi ────────────────────────────────────────────────────────
    public static function setErrors(array $errors): void
    {
        self::flash('errors', $errors);
    }

    public static function errors(): array
    {
        return self::getFlash('errors', []);
    }

    public static function hasError(string $field): bool
    {
        return isset(self::errors()[$field]);
    }

    public static function error(string $field): ?string
    {
        $errors = self::errors();

        return $errors[$field] ?? null;
    }

    public static function firstError(): ?string
    {
        $errors = self::errors();

        return $errors ? reset($errors) : null;
    }

    // ── Input lama (repopulate form setelah gagal validasi) ───────────────────
    public static function flashInput(array $input): void
    {
        unset($input['_token'], $input['_method'], $input['password'], $input['password_confirmation']);
        self::flash('_old_input', $input);
    }

    public static function old(string $key, mixed $default = null): mixed
    {
        $old = self::getFlash('_old_input', []);

        return $old[$key] ?? $default;
    }

    // ── CSRF ──────────────────────────────────────────────────────────────────
    public static function csrfToken(): string
    {
        if (empty($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        return is_string($token) && !empty($_SESSION['_token']) && hash_equals($_SESSION['_token'], $token);
    }
}
