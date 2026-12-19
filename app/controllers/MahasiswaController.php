<?php
/**
 * Halaman publik, autentikasi, profil, dashboard, cari partner, eksplor topik.
 */

class MahasiswaController extends Controller
{
    // ── Beranda ───────────────────────────────────────────────────────────────
    public function home(): void
    {
        view('home', ['title' => 'Smart Finder – Platform Belajar Mahasiswa'], null);
    }

    // ── Login ─────────────────────────────────────────────────────────────────
    public function loginForm(): void
    {
        if (Auth::check()) {
            Request::redirect('/dashboard');
        }

        view('login', ['title' => 'Masuk – Smart Finder'], null);
    }

    public function loginProses(): void
    {
        $errors = Request::validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], ['email' => 'Email atau password salah.']);

        if ($errors) {
            $this->balik($errors, ['email' => Request::input('email')]);
        }

        if (!Auth::attempt((string) Request::input('email'), (string) Request::input('password'))) {
            $this->balik(['email' => 'Email atau password salah.'], ['email' => Request::input('email')]);
        }

        $user = Auth::user();
        if (!$user || !(int) $user->profile_completed) {
            Request::redirect('/lengkapi-profil');
        }

        Session::flash('welcome', 'Selamat datang kembali, ' . $user->nama . '!');
        Request::redirect('/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();

        // Session sudah dihancurkan, mulai sesi baru hanya untuk pesan keluar.
        Session::start(AppConfig::session());
        Session::flash('success', 'Berhasil keluar.');
        Request::redirect('/login');
    }

    // ── Daftar ────────────────────────────────────────────────────────────────
    public function daftarForm(): void
    {
        view('daftar', ['title' => 'Daftar – Smart Finder'], null);
    }

    public function daftarSimpan(): void
    {
        $errors = Request::validate([
            'nama'     => 'required|max:255',
            'username' => 'required|max:100|unique:mahasiswa,username',
            'email'    => 'required|email|unique:mahasiswa,email',
            'password' => 'required|min:6|confirmed',
            'phone'    => 'max:20',
        ]);

        if ($errors) {
            $this->balik($errors, Request::all());
        }

        $hash = password_hash((string) Request::input('password'), PASSWORD_DEFAULT);
        $now = date('Y-m-d H:i:s');

        $userId = Database::insert(
            'INSERT INTO users (name, email, password, created_at, updated_at) VALUES (?,?,?,?,?)',
            [Request::input('nama'), Request::input('email'), $hash, $now, $now]
        );

        $mahasiswaId = Database::insert(
            'INSERT INTO mahasiswa (user_id, nama, username, email, password, phone, profile_completed, created_at, updated_at)
             VALUES (?,?,?,?,?,?,?,?,?)',
            [
                $userId,
                Request::input('nama'),
                Request::input('username'),
                Request::input('email'),
                $hash,
                Request::input('phone'),
                0,
                $now,
                $now,
            ]
        );

        Auth::loginById($mahasiswaId);
        Session::flash('success', 'Akun berhasil dibuat! Lengkapi profilmu.');

        Request::redirect('/lengkapi-profil');
    }

    // ── Lupa sandi (kode OTP ditampilkan di halaman, tanpa email server) ──────
    public function lupaSandi(): void
    {
        view('lupa-sandi', ['title' => 'Lupa Sandi – Smart Finder'], null);
    }

    public function kirimKode(): void
    {
        $errors = Request::validate(['email' => 'required|email']);

        if (!$errors) {
            $ada = Database::value('SELECT COUNT(*) FROM mahasiswa WHERE email = ?', [Request::input('email')]);
            if (!(int) $ada) {
                $errors = ['email' => 'Email tidak ditemukan di sistem kami.'];
            }
        }

        if ($errors) {
            $this->balik($errors);
        }

        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        Database::run(
            'UPDATE mahasiswa SET reset_code = ?, reset_code_expires_at = ? WHERE email = ?',
            [$kode, $expires, Request::input('email')]
        );

        Session::put('reset_email', Request::input('email'));
        Session::put('reset_kode', $kode);

        view('reset-terkirim', [
            'title' => 'Kode Terkirim – Smart Finder',
            'email' => Request::input('email'),
            'kode'  => $kode,
        ], null);
    }

    public function verifikasiForm(): void
    {
        view('verifikasi-kode', ['title' => 'Verifikasi Kode – Smart Finder'], null);
    }

    public function verifikasiProses(): void
    {
        $errors = Request::validate(['kode' => 'required|digits:6']);

        if ($errors) {
            $this->balik($errors);
        }

        $email = Session::get('reset_email');
        $row = Database::first(
            'SELECT * FROM mahasiswa WHERE email = ? AND reset_code = ? AND reset_code_expires_at IS NOT NULL LIMIT 1',
            [$email, Request::input('kode')]
        );

        if (!$row || strtotime((string) $row['reset_code_expires_at']) < time()) {
            $this->balik(['kode' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }

        Session::put('reset_verified', true);
        Request::redirect('/ganti-sandi');
    }

    public function gantiSandiForm(): void
    {
        if (!Session::get('reset_verified') || !Session::get('reset_email')) {
            Session::flash('error', 'Silakan mulai dari awal proses lupa sandi.');
            Request::redirect('/lupa-sandi');
        }

        view('ganti-sandi', ['title' => 'Ganti Sandi – Smart Finder'], null);
    }

    public function gantiSandiProses(): void
    {
        if (!Session::get('reset_verified') || !Session::get('reset_email')) {
            Request::redirect('/lupa-sandi');
        }

        $errors = Request::validate([
            'password' => 'required|min:6|confirmed',
        ]);

        if ($errors) {
            $this->balik($errors);
        }

        $email = Session::get('reset_email');
        $hash = password_hash((string) Request::input('password'), PASSWORD_DEFAULT);

        Database::run('UPDATE mahasiswa SET password = ?, reset_code = NULL, reset_code_expires_at = NULL WHERE email = ?', [$hash, $email]);
        Database::run('UPDATE users SET password = ? WHERE email = ?', [$hash, $email]);

        Session::forget(['reset_email', 'reset_kode', 'reset_verified']);
        Request::redirect('/reset-berhasil');
    }

    public function resetBerhasil(): void
    {
        view('reset-berhasil', ['title' => 'Reset Berhasil – Smart Finder'], null);
    }

    // ── Login Google (simulasi pilih akun, tanpa OAuth) ──────────────────────
    public function googleLogin(): void
    {
        view('google-login', ['title' => 'Masuk dengan Google – Smart Finder'], null);
    }

    public function googlePilihAkun(): void
    {
        $errors = Request::validate([
            'email' => 'required|email',
            'nama'  => 'required|max:255',
        ]);

        if ($errors) {
            $this->balik($errors);
        }

        $row = Database::first('SELECT * FROM mahasiswa WHERE email = ? LIMIT 1', [Request::input('email')]);

        if (!$row) {
            $base = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string) Request::input('nama')) ?: 'user');
            $username = $base . random_int(100, 999);
            while (Database::value('SELECT COUNT(*) FROM mahasiswa WHERE username = ?', [$username])) {
                $username = $base . random_int(1000, 9999);
            }

            $now = date('Y-m-d H:i:s');
            $randomPass = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
            $userId = Database::insert(
                'INSERT INTO users (name, email, password, google_id, provider, created_at, updated_at) VALUES (?,?,?,?,?,?,?)',
                [Request::input('nama'), Request::input('email'), $randomPass, 'sim-' . random_int(10000, 99999), 'google', $now, $now]
            );
            $newId = Database::insert(
                'INSERT INTO mahasiswa (user_id, nama, username, email, password, provider, profile_completed, created_at, updated_at)
                 VALUES (?,?,?,?,?,?,?,?,?)',
                [$userId, Request::input('nama'), $username, Request::input('email'), $randomPass, 'google', 0, $now, $now]
            );
            $row = Database::first('SELECT * FROM mahasiswa WHERE id = ?', [$newId]);
        }

        Auth::loginById((int) $row['id']);

        if (!(int) $row['profile_completed']) {
            Request::redirect('/lengkapi-profil');
        }

        Request::redirect('/dashboard');
    }

    // ── Profil ────────────────────────────────────────────────────────────────
    public function profil(): void
    {
        Auth::requireLogin();
        $mahasiswa = $this->mahasiswa();

        $stats = [
            'sesi_belajar' => 15,
            'partner'      => 4,
            'hari_aktif'   => 10,
        ];

        view('profil', [
            'title'     => 'Profil Saya – Smart Finder',
            'mahasiswa' => $mahasiswa,
            'stats'     => $stats,
        ], 'layouts.dashboard');
    }

    public function lengkapiProfil(): void
    {
        Auth::requireLogin();

        view('lengkapi-profil', [
            'title'     => 'Lengkapi Profil – Smart Finder',
            'mahasiswa' => $this->mahasiswa(),
        ], null);
    }

    public function simpanProfil(): void
    {
        Auth::requireLogin();

        $errors = Request::validate([
            'program_studi' => 'required|max:255',
            'provinsi'      => 'required|max:255',
            'universitas'   => 'required|max:255',
            'topik_minat'   => 'max:255',
        ]);

        if ($errors) {
            $this->balik($errors);
        }

        $akun = $this->mahasiswa();
        $foto = $akun->foto_profil ?? null;

        // Foto profil disimpan sebagai data URI base64 (kompatibel dengan data lama).
        $file = Request::file('foto_profil');
        if ($file) {
            if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
                $this->balik(['foto_profil' => 'Ukuran foto profil tidak boleh lebih dari 2MB.']);
            }
            $mime = mime_content_type($file['tmp_name']) ?: 'image/jpeg';
            if (!str_starts_with($mime, 'image/')) {
                $this->balik(['foto_profil' => 'File harus berupa gambar.']);
            }
            $foto = 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($file['tmp_name']));
        }

        $topikInput = $_POST['topik_minat'] ?? [];
        $topik = is_array($topikInput) ? implode(',', array_map('trim', $topikInput)) : trim((string) $topikInput);

        Database::run(
            'UPDATE mahasiswa SET program_studi = ?, provinsi = ?, universitas = ?, foto_profil = ?, topik_minat = ?,
                jurusan = ?, minat_belajar = ?, skill = ?, profile_completed = 1, updated_at = NOW() WHERE id = ?',
            [
                Request::input('program_studi'),
                Request::input('provinsi'),
                Request::input('universitas'),
                $foto,
                $topik,
                Request::input('program_studi'),
                $topik,
                $topik,
                $akun->id,
            ]
        );

        Session::flash('welcome', 'Halo, ' . $akun['nama'] . '! Selamat datang di Smart Finder!');
        Request::redirect('/dashboard');
    }

    // ── Dashboard ─────────────────────────────────────────────────────────────
    public function dashboard(): void
    {
        Auth::requireLogin();

        $partners = User::hydrate(Database::all(
            'SELECT u.* FROM users u JOIN mahasiswa m ON m.user_id = u.id
             WHERE u.id <> ? AND m.profile_completed = 1 ORDER BY RAND() LIMIT 4',
            [$this->userId()]
        ));

        view('dashboard', [
            'title'     => 'Dashboard – Smart Finder',
            'mahasiswa' => $this->mahasiswa(),
            'partners'  => $partners,
            'topiks'    => $this->topikPopuler(4),
        ], 'layouts.dashboard');
    }

    // ── Cari partner ──────────────────────────────────────────────────────────
    public function cariPartner(): void
    {
        Auth::requireLogin();

        $sql = 'SELECT u.* FROM users u JOIN mahasiswa m ON m.user_id = u.id WHERE u.id <> ?';
        $params = [$this->userId()];

        if (Request::filled('search')) {
            $q = '%' . strtolower((string) Request::input('search')) . '%';
            $sql .= ' AND (LOWER(u.name) LIKE ? OR LOWER(u.email) LIKE ? OR LOWER(m.username) LIKE ?
                      OR LOWER(m.program_studi) LIKE ? OR LOWER(m.universitas) LIKE ? OR LOWER(m.skill) LIKE ?)';
            array_push($params, $q, $q, $q, $q, $q, $q);
        }

        if (Request::filled('topik') && Request::input('topik') !== 'all') {
            $sql .= ' AND m.topik_minat LIKE ?';
            $params[] = '%' . Request::input('topik') . '%';
        }

        if (Request::filled('keahlian') && Request::input('keahlian') !== 'all') {
            $sql .= ' AND (m.skill LIKE ? OR m.keahlian_custom LIKE ?)';
            $params[] = '%' . Request::input('keahlian') . '%';
            $params[] = '%' . Request::input('keahlian') . '%';
        }

        if (Request::filled('jadwal') && Request::input('jadwal') !== 'all') {
            $sql .= ' AND m.jadwal_kosong LIKE ?';
            $params[] = '%' . Request::input('jadwal') . '%';
        }

        $sql .= ' ORDER BY u.name ASC';

        $partners = User::hydrate(Database::all($sql, $params));

        view('cari-partner', [
            'title'     => 'Cari Partner – Smart Finder',
            'mahasiswa' => $this->mahasiswa(),
            'partners'  => $partners,
        ], 'layouts.dashboard');
    }

    public function cariTeman(): void
    {
        Auth::requireLogin();

        view('cari-teman', [
            'title'     => 'Cari Teman – Smart Finder',
            'mahasiswa' => $this->mahasiswa(),
        ], 'layouts.dashboard');
    }

    // ── Eksplor topik ─────────────────────────────────────────────────────────
    public function eksplorTopik(): void
    {
        Auth::requireLogin();

        $sql = 'SELECT * FROM materials';
        $params = [];
        if (Request::filled('topic')) {
            $sql .= ' WHERE topic = ?';
            $params[] = Request::input('topic');
        }
        $sql .= ' ORDER BY created_at DESC';

        view('eksplor-topik', [
            'title'          => 'Eksplor Topik – Smart Finder',
            'materials'      => Material::hydrate(Database::all($sql, $params)),
            'popularTopics'  => $this->topikPopuler(6),
        ], 'layouts.dashboard');
    }

    public function heartbeat(): void
    {
        header('Content-Type: application/json');

        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode(['status' => 'unauthenticated']);
            return;
        }

        Database::run('UPDATE mahasiswa SET is_online = 1, last_seen = NOW() WHERE id = ?', [$this->userId()]);
        echo json_encode(['status' => 'success']);
    }
}
