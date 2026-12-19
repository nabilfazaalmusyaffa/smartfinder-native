<?php
/**
 * Helper global yang dipakai di view — meniru sebagian fungsi Blade/framework
 * tetapi ditulis sendiri dengan PHP murni.
 */

/** URL asset di folder public. */
function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/');
}

/** URL absolut dalam aplikasi. */
function url(string $path = '/'): string
{
    return $path === '/' ? '/' : '/' . ltrim($path, '/');
}

/** URL berdasarkan nama route yang didaftarkan di routes.php. */
function route(string $name, array|int|string $params = []): string
{
    // route('x', 5) dianggap sebagai parameter pertama pada {placeholder}.
    if (!is_array($params)) {
        $params = [$params];
    }

    return Router::named($name, $params);
}

/** Field csrf tersembunyi untuk form. */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Session::csrfToken()) . '">';
}

/** Field method override untuk form HTML (PATCH/DELETE). */
function method_field(string $method): string
{
    return '<input type="hidden" name="_method" value="' . e(strtoupper($method)) . '">';
}

/** Data sesi sekali pakai. */
function session(string $key, mixed $default = null): mixed
{
    return Session::get($key, $default);
}

/** Input lama dari form yang gagal validasi. */
function old(string $key, mixed $default = null): mixed
{
    return Session::old($key, $default);
}

/** Statistik teks: format angka ribuan gaya Indonesia. */
function format_angka(int|float $value): string
{
    return number_format($value, 0, ',', '.');
}

/** Potongan teks aman untuk kartu. */
function potong(string $text, int $limit = 120): string
{
    $text = trim(strip_tags($text));

    return mb_strlen($text) > $limit ? mb_substr($text, 0, $limit - 1) . '…' : $text;
}

/** Inisial nama untuk avatar. */
function inisial(string $nama): string
{
    $nama = trim($nama);
    if ($nama === '') {
        return '?';
    }

    $kata = preg_split('/\s+/', $nama);

    return strtoupper(mb_substr($kata[0], 0, 1) . (isset($kata[1]) ? mb_substr($kata[1], 0, 1) : ''));
}

/** Waktu relatif sederhana (baru saja, 5 menit lalu, dst). */
function waktu_lalu(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }

    $ts = strtotime($datetime);
    $diff = time() - $ts;

    return match (true) {
        $diff < 60      => 'baru saja',
        $diff < 3600    => floor($diff / 60) . ' menit lalu',
        $diff < 86400   => floor($diff / 3600) . ' jam lalu',
        $diff < 604800  => floor($diff / 86400) . ' hari lalu',
        default         => date('d M Y', $ts),
    };
}

/** Tanggal Indonesia singkat. */
function tanggal_id(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }

    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $ts = strtotime($datetime);

    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Pesan error validasi per field. */
function error(string $field): ?string
{
    return Session::error($field);
}

/** Semua error validasi. */
function errors(): array
{
    return Session::errors();
}

/** Cek apakah ada error untuk field tertentu. */
function has_error(string $field): bool
{
    return Session::hasError($field);
}

/** Ambil gambar profil: base64 dari database atau avatar default berdasarkan inisial. */
function avatar_src(?array $user): string
{
    if ($user && !empty($user['foto_profil'])) {
        return $user['foto_profil'];
    }

    return '';
}
