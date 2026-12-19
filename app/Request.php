<?php
/**
 * Request: pembungkus input, unggahan berkas, dan validasi.
 */

class Request
{
    public static function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public static function uri(): string
    {
        return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    }

    public static function input(string $key, mixed $default = null): mixed
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;

        return is_string($value) ? trim($value) : $value;
    }

    public static function all(): array
    {
        return array_merge($_GET, $_POST);
    }

    public static function filled(string $key): bool
    {
        $value = self::input($key);

        return $value !== null && $value !== '' && $value !== [];
    }

    public static function boolean(string $key): bool
    {
        return in_array(self::input($key), ['1', 'true', 'on', 'yes', true], true);
    }

    public static function file(string $key): ?array
    {
        $file = $_FILES[$key] ?? null;

        return ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) ? $file : null;
    }

    // ── URL helper ────────────────────────────────────────────────────────────
    public static function isPost(): bool
    {
        return self::method() === 'POST';
    }

    /** Redirect 302 lalu hentikan eksekusi. */
    public static function redirect(string $url, int $status = 302): void
    {
        header('Location: ' . $url, true, $status);
        exit;
    }

    /** Kembali ke halaman asal (fallback ke dashboard). */
    public static function back(string $fallback = '/dashboard'): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $host = $_SERVER['HTTP_HOST'] ?? '';

        if ($referer && ($host === '' || str_contains($referer, $host))) {
            self::redirect($referer);
        }

        self::redirect($fallback);
    }

    // ── Validasi sederhana ────────────────────────────────────────────────────
    /**
     * Aturan yang didukung: required, email, min:n, max:n, confirmed, unique:tabel,kolom, digits:n, numeric.
     * Mengembalikan array error; bila kosong berarti lolos.
     */
    public static function validate(array $rules, array $messages = []): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleString) {
            $value = self::input($field);
            $label = ucfirst(str_replace('_', ' ', $field));

            foreach (explode('|', $ruleString) as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
                $failed = false;

                switch ($name) {
                    case 'required':
                        $failed = $value === null || $value === '' || $value === [];
                        break;
                    case 'email':
                        $failed = $value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL);
                        break;
                    case 'numeric':
                        $failed = $value !== null && $value !== '' && !is_numeric($value);
                        break;
                    case 'digits':
                        $failed = $value !== null && $value !== '' && (!ctype_digit((string) $value) || strlen((string) $value) !== (int) $param);
                        break;
                    case 'min':
                        $failed = $value !== null && $value !== '' && mb_strlen((string) $value) < (int) $param;
                        break;
                    case 'max':
                        $failed = $value !== null && $value !== '' && mb_strlen((string) $value) > (int) $param;
                        break;
                    case 'confirmed':
                        $failed = $value !== self::input($field . '_confirmation');
                        break;
                    case 'unique':
                        // unique:tabel,kolom[,abaikan_id]
                        $parts = explode(',', (string) $param);
                        $table = $parts[0] ?? '';
                        $column = $parts[1] ?? $field;
                        $ignore = $parts[2] ?? null;
                        if ($value !== null && $value !== '' && $table) {
                            $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = ?";
                            $params = [$value];
                            if ($ignore) {
                                $sql .= ' AND id <> ?';
                                $params[] = $ignore;
                            }
                            $failed = (int) Database::value($sql, $params) > 0;
                        }
                        break;
                }

                if ($failed) {
                    $key = $name . (isset($param) ? ':' . $param : '');
                    $default = match ($name) {
                        'required' => "{$label} wajib diisi.",
                        'email'    => "Format {$label} tidak valid.",
                        'numeric'  => "{$label} harus berupa angka.",
                        'digits'   => "{$label} harus {$param} digit angka.",
                        'min'      => "{$label} minimal {$param} karakter.",
                        'max'      => "{$label} maksimal {$param} karakter.",
                        'confirmed' => "Konfirmasi {$label} tidak sama.",
                        'unique'   => "{$label} sudah terdaftar.",
                        default    => "{$label} tidak valid.",
                    };
                    $errors[$field] = $messages[$field] ?? $messages[$key] ?? $default;
                    break;
                }
            }
        }

        return $errors;
    }
}
