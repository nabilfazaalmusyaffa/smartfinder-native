<?php
/**
 * Auth: login mahasiswa berbasis session (tanpa framework).
 * Data user diambil dari tabel `mahasiswa`, ditambah kolom akun di tabel `users`
 * agar kompatibel dengan struktur lama.
 */

class Auth
{
    private static Mahasiswa|null $user = null;

    public static function attempt(string $email, string $password): bool
    {
        $row = Database::first(
            'SELECT * FROM mahasiswa WHERE email = ? LIMIT 1',
            [$email]
        );

        if (!$row || !password_verify($password, (string) $row['password'])) {
            return false;
        }

        Session::regenerate();
        Session::put('mahasiswa_id', (int) $row['id']);
        Session::put('mahasiswa_nama', $row['nama']);
        Session::put('mahasiswa_email', $row['email']);
        self::$user = new Mahasiswa($row);

        Database::run('UPDATE mahasiswa SET is_online = 1, last_seen = NOW() WHERE id = ?', [$row['id']]);

        return true;
    }

    public static function loginById(int $id): bool
    {
        $row = Database::first('SELECT * FROM mahasiswa WHERE id = ? LIMIT 1', [$id]);

        if (!$row) {
            return false;
        }

        Session::regenerate();
        Session::put('mahasiswa_id', (int) $row['id']);
        Session::put('mahasiswa_nama', $row['nama']);
        Session::put('mahasiswa_email', $row['email']);
        self::$user = new Mahasiswa($row);

        return true;
    }

    public static function user(): ?Mahasiswa
    {
        if (self::$user !== null) {
            return self::$user;
        }

        $id = Session::get('mahasiswa_id');
        if (!$id) {
            return null;
        }

        $row = Database::first('SELECT * FROM mahasiswa WHERE id = ? LIMIT 1', [(int) $id]);
        self::$user = $row ? new Mahasiswa($row) : null;

        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $user = self::user();

        return $user ? (int) $user['id'] : null;
    }

    public static function logout(): void
    {
        $id = self::id();
        if ($id) {
            Database::run('UPDATE mahasiswa SET is_online = 0, last_seen = NOW() WHERE id = ?', [$id]);
        }

        Session::destroy();
        self::$user = null;
    }

    /** Lindungi halaman: harus login, kalau tidak dilempar ke /login. */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Silakan login terlebih dahulu.');
            Request::redirect('/login');
        }
    }
}
