<?php
/**
 * Model dasar: membungkus array hasil query menjadi objek yang bisa diakses
 * seperti model framework (properti + relasi), tanpa ORM.
 *
 * - Properti: $post->title
 * - Tanggal:  $post->created_at->diffForHumans(), ->format('H:i'), ->iso()
 * - Relasi:   $post->user, $post->comments, ...
 */

class Model implements ArrayAccess
{
    protected array $attributes = [];
    protected array $relations = [];

    /** Peta relasi: nama relasi => [jenis, class/target, foreign key lokal, owner key] */
    protected static array $relationMap = [];

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    public static function hydrate(array $rows): array
    {
        return array_map(fn($row) => new static($row), $rows);
    }

    public static function find(int|string|null $id): ?static
    {
        if ($id === null || $id === '') {
            return null;
        }
        $row = Database::first('SELECT * FROM ' . static::table() . ' WHERE id = ? LIMIT 1', [$id]);

        return $row ? new static($row) : null;
    }

    /** Versi sederhana dari where(): bandingkan kolom = nilai. */
    public static function where(string $column, mixed $value): array
    {
        $rows = Database::all('SELECT * FROM ' . static::table() . " WHERE `{$column}` = ?", [$value]);

        return static::hydrate($rows);
    }

    public static function firstWhere(string $column, mixed $value): ?static
    {
        $rows = static::where($column, $value);

        return $rows[0] ?? null;
    }

    public static function count(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM ' . static::table());
    }

    public static function table(): string
    {
        return static::TABLE;
    }

    // ── Akses atribut ────────────────────────────────────────────────────────
    public function __get(string $key): mixed
    {
        if (array_key_exists($key, $this->relations)) {
            return $this->relations[$key];
        }

        $value = $this->attributes[$key] ?? null;

        // Kolom timestamp dikembalikan sebagai objek Tanggal supaya ->format() jalan.
        if (in_array($key, ['created_at', 'updated_at', 'event_date', 'last_message_at', 'read_at',
            'last_seen', 'joined_at', 'reset_code_expires_at'], true) && $value !== null) {
            return new Tanggal($value);
        }

        return $value;
    }

    public function __isset(string $key): bool
    {
        return isset($this->attributes[$key]) || isset($this->relations[$key]);
    }

    public function toArray(): array
    {
        return $this->attributes;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->attributes[$key] ?? $default;

        return $value;
    }

    /** Set relasi yang sudah dimuat lebih dulu (dipakai controller). */
    public function setRelation(string $name, mixed $value): void
    {
        $this->relations[$name] = $value;
    }

    public function getRelation(string $name)
    {
        if (!array_key_exists($name, $this->relations)) {
            $this->relations[$name] = $this->loadRelation($name);
        }

        return $this->relations[$name];
    }

    protected function loadRelation(string $name): mixed
    {
        $map = static::$relationMap[$name] ?? null;
        if (!$map) {
            return null;
        }

        [$type, $class, $localKey, $ownerKey] = $map;
        $foreignValue = $this->attributes[$localKey] ?? null;

        if ($foreignValue === null) {
            return $type === 'many' ? [] : null;
        }

        if ($type === 'one') {
            $row = Database::first('SELECT * FROM ' . $class::TABLE . " WHERE `{$ownerKey}` = ? LIMIT 1", [$foreignValue]);

            return $row ? new $class($row) : null;
        }

        $rows = Database::all('SELECT * FROM ' . $class::TABLE . " WHERE `{$ownerKey}` = ?", [$foreignValue]);

        return $class::hydrate($rows);
    }

    // ── ArrayAccess (berguna untuk kode bergaya array) ───────────────────────
    public function offsetExists(mixed $offset): bool
    {
        return $this->__isset((string) $offset);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->__get((string) $offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->attributes[(string) $offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->attributes[(string) $offset], $this->relations[(string) $offset]);
    }
}

/**
 * Objek tanggal kecil pengganti Carbon.
 */
class Tanggal
{
    private int $ts;

    public function __construct(string $value)
    {
        $this->ts = strtotime($value) ?: time();
    }

    public function format(string $format): string
    {
        // Terjemahkan format Carbon yang umum ke format PHP.
        $map = ['d M Y' => 'd M Y', 'H:i' => 'H:i', 'Y-m-d' => 'Y-m-d', 'd/m/Y' => 'd/m/Y'];

        return date($map[$format] ?? $format, $this->ts);
    }

    public function iso(): string
    {
        return date('c', $this->ts);
    }

    /** Format gaya Carbon: isoFormat('dddd, D MMMM Y · HH:mm') */
    public function isoFormat(string $pattern): string
    {
        $hari = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'];

        $ganti = [
            'dddd' => $hari[date('l', $this->ts)] ?? date('l', $this->ts),
            'dd'   => substr((string) ($hari[date('l', $this->ts)] ?? ''), 0, 3),
            'MMMM' => $bulan[(int) date('n', $this->ts)],
            'MMM'  => substr($bulan[(int) date('n', $this->ts)], 0, 3),
            'YYYY' => date('Y', $this->ts),
            'HH'   => date('H', $this->ts),
            'mm'   => date('i', $this->ts),
            'DD'   => date('d', $this->ts),
            'D'    => date('j', $this->ts),
        ];

        return strtr($pattern, $ganti);
    }

    public function timestamp(): int
    {
        return $this->ts;
    }

    public function diffForHumans(): string
    {
        return waktu_lalu(date('Y-m-d H:i:s', $this->ts));
    }

    public function isToday(): bool
    {
        return date('Y-m-d', $this->ts) === date('Y-m-d');
    }

    public function isYesterday(): bool
    {
        return date('Y-m-d', $this->ts) === date('Y-m-d', strtotime('-1 day'));
    }

    public function toDateString(): string
    {
        return date('Y-m-d', $this->ts);
    }

    public function __toString(): string
    {
        return date('Y-m-d H:i:s', $this->ts);
    }
}
