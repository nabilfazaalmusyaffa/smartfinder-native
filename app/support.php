<?php
/**
 * Pengganti kecil untuk kelas Str / Carbon / Auth milik framework.
 * Semua helper lain ada di app/helpers.php.
 */

class Str
{
    public static function limit(string $value, int $limit = 100, string $end = '...'): string
    {
        $value = trim($value);
        if (mb_strlen($value) <= $limit) {
            return $value;
        }

        return mb_substr($value, 0, $limit - mb_strlen($end)) . $end;
    }

    public static function slug(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);

        return trim((string) $value, '-');
    }

    public static function contains(string $haystack, string|array $needles): bool
    {
        foreach ((array) $needles as $needle) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    public static function upper(string $value): string
    {
        return mb_strtoupper($value);
    }
}

/**
 * Collection sederhana: array dengan method count()/first()/isEmpty()
 * seperti yang dipanggil di view hasil konversi.
 */
class Koleksi implements Countable, IteratorAggregate, ArrayAccess
{
    public function __construct(private array $items = [])
    {
    }

    public function all(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function first(): mixed
    {
        return $this->items[array_key_first($this->items)] ?? null;
    }

    public function last(): mixed
    {
        return $this->items ? $this->items[array_key_last($this->items)] : null;
    }

    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    public function isNotEmpty(): bool
    {
        return !empty($this->items);
    }

    public function map(callable $fn): static
    {
        return new static(array_map($fn, $this->items));
    }

    public function filter(?callable $fn = null): static
    {
        return new static(array_values(array_filter($this->items, $fn ?? fn($v) => (bool) $v)));
    }

    public function sortByDesc(string $key): static
    {
        $items = $this->items;
        usort($items, fn($a, $b) => ($b[$key] ?? null) <=> ($a[$key] ?? null));

        return new static($items);
    }

    public function take(int $limit): static
    {
        return new static(array_slice($this->items, 0, $limit));
    }

    public function join(string $glue, ?string $key = null): string
    {
        $values = $key === null
            ? $this->items
            : array_map(fn($item) => is_array($item) ? ($item[$key] ?? '') : ($item->{$key} ?? ''), $this->items);

        return implode($glue, $values);
    }

    public function pluck(string $key): array
    {
        return array_map(fn($item) => is_array($item) ? ($item[$key] ?? null) : ($item->{$key} ?? null), $this->items);
    }

    public function getIterator(): Iterator
    {
        return new ArrayIterator($this->items);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->items[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->items[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if ($offset === null) {
            $this->items[] = $value;
        } else {
            $this->items[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->items[$offset]);
    }
}

/** Bungkus array menjadi Koleksi. */
function collect(array|Koleksi $items = []): Koleksi
{
    if ($items instanceof Koleksi) {
        return $items;
    }

    return new Koleksi($items);
}

/**
 * Pengganti request() milik framework: cukup untuk cek route aktif.
 */
class RequestContext
{
    private static string $currentRoute = '';

    public static function setRoute(string $name): void
    {
        self::$currentRoute = $name;
    }

    public static function current(): string
    {
        return self::$currentRoute;
    }

    public static function is(string $pattern): bool
    {
        if ($pattern === self::$currentRoute) {
            return true;
        }

        if (str_contains($pattern, '*')) {
            $regex = '#^' . str_replace('\*', '.*', preg_quote($pattern, '#')) . '$#';

            return (bool) preg_match($regex, self::$currentRoute);
        }

        return false;
    }
}

/** Helper gaya framework: request()->routeIs('dashboard'). */
function request(): object
{
    return new class {
        public function routeIs(string $pattern): bool
        {
            return RequestContext::is($pattern);
        }
    };
}

/**
 * Pengganti optional() milik framework: akses properti yang aman saat null.
 * optional($p)->program_studi mengembalikan null, bukan error.
 */
function optional(mixed $value): mixed
{
    if ($value !== null) {
        return $value;
    }

    return new class {
        public function __get(string $key): mixed
        {
            return null;
        }

        public function __call(string $method, array $args): mixed
        {
            return null;
        }
    };
}

/** URL gambar profil: data URI base64 atau berkas di public/assets/images/profil. */
function foto_profil_url(?string $foto): string
{
    if (!$foto) {
        return asset('images/avatar-default.svg');
    }

    if (str_starts_with($foto, 'data:') || str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
        return $foto;
    }

    return asset('images/profil/' . ltrim($foto, '/'));
}

/** Path file unggahan (postingan/materi) yang bisa diakses browser. */
function lampiran_url(?string $path): string
{
    return $path ? asset('uploads/' . ltrim($path, '/')) : '';
}

/** Format ukuran berkas. */
function ukuran_file(?int $bytes): string
{
    if (!$bytes) {
        return '-';
    }

    $units = ['B', 'KB', 'MB', 'GB'];
    $i = 0;
    $size = (float) $bytes;
    while ($size >= 1024 && $i < count($units) - 1) {
        $size /= 1024;
        $i++;
    }

    return round($size, $size >= 10 ? 0 : 1) . ' ' . $units[$i];
}
