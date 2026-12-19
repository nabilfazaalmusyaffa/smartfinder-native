<?php
/**
 * Lapisan view: pengganti Blade dengan PHP murni.
 *
 * View hasil konversi sudah memuat layout-nya sendiri di baris terakhir
 * (require __DIR__ . '/layouts/dashboard.php'), jadi render() cukup
 * menjalankan view satu kali lalu mencetak hasilnya.
 *
 * Helper yang tersedia di view: e(), route(), asset(), csrf_field(),
 * method_field(), old(), session(), error(), has_error(), errors().
 */

class View
{
    private static string $dir = '';

    public static function setDirectory(string $dir): void
    {
        self::$dir = rtrim($dir, '/');
    }

    /** Render satu view (layout ditangani di dalam view itu sendiri). */
    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        echo self::capture($view, $data);
    }

    /** Ambil hasil render view sebagai string (dipakai untuk partial/layout). */
    public static function capture(string $view, array $data = []): string
    {
        $file = self::$dir . '/' . str_replace('.', '/', $view) . '.php';

        if (!is_file($file)) {
            http_response_code(500);

            return '<pre>View tidak ditemukan: ' . e($view) . '</pre>';
        }

        // $__sections dipakai view hasil konversi untuk menyimpan section layout.
        $__sections = $data['__sections'] ?? [];
        extract($data, EXTR_SKIP);

        ob_start();
        include $file;

        return (string) ob_get_clean();
    }

    /** Muat partial di dalam view: View::partial('components.notif-card', [...]) */
    public static function partial(string $view, array $data = []): string
    {
        return self::capture($view, $data);
    }
}

/** Cetak aman (htmlspecialchars). */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Render view. */
function view(string $name, array $data = [], ?string $layout = null): void
{
    View::render($name, $data, $layout);
}
