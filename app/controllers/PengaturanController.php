<?php
/**
 * Notifikasi, pengaturan akun, materi belajar, dan profil partner publik.
 */

class PengaturanController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        view('pengaturan', [
            'title'     => 'Pengaturan – Smart Finder',
            'user'      => Auth::user(),
            'mahasiswa' => $this->mahasiswa(),
            'tab'       => (string) (Request::input('tab', 'akun') ?? 'akun'),
        ], 'layouts.dashboard');
    }

    public function updateAccount(): void
    {
        Auth::requireLogin();

        $errors = Request::validate([
            'nama'      => 'required|max:255',
            'username'  => 'required|max:100|unique:mahasiswa,username,' . $this->userId(),
            'email'     => 'required|email|unique:mahasiswa,email,' . $this->userId(),
            'phone'     => 'max:20',
            'program_studi' => 'max:255',
            'universitas'   => 'max:255',
            'angkatan'      => 'max:50',
        ]);

        if ($errors) {
            $this->balik($errors);
        }

        Database::run(
            'UPDATE mahasiswa SET nama = ?, username = ?, email = ?, phone = ?, program_studi = ?, universitas = ?,
                angkatan = ?, jurusan = ?, bio = ?, updated_at = NOW() WHERE id = ?',
            [
                Request::input('nama'),
                Request::input('username'),
                Request::input('email'),
                Request::input('phone'),
                Request::input('program_studi'),
                Request::input('universitas'),
                Request::input('angkatan'),
                Request::input('program_studi'),
                Request::input('bio'),
                $this->userId(),
            ]
        );

        Database::run(
            'UPDATE users SET name = ?, email = ?, updated_at = NOW() WHERE id = (SELECT user_id FROM mahasiswa WHERE id = ?)',
            [Request::input('nama'), Request::input('email'), $this->userId()]
        );

        Session::put('mahasiswa_nama', Request::input('nama'));
        Session::put('mahasiswa_email', Request::input('email'));
        Session::flash('success', 'Data akun berhasil diperbarui.');

        Request::redirect('/pengaturan?tab=akun');
    }

    public function updatePreferences(): void
    {
        Auth::requireLogin();

        $topik = $_POST['topik_minat'] ?? [];
        $topikString = is_array($topik) ? implode(',', array_map('trim', $topik)) : trim((string) $topik);

        Database::run(
            'UPDATE mahasiswa SET topik_minat = ?, minat_belajar = ?, skill = ?, tingkat_kemampuan = ?,
                waktu_belajar = ?, updated_at = NOW() WHERE id = ?',
            [
                $topikString,
                $topikString,
                $topikString,
                Request::input('tingkat_kemampuan'),
                Request::input('waktu_belajar'),
                $this->userId(),
            ]
        );

        Session::flash('success', 'Preferensi belajar berhasil disimpan.');
        Request::redirect('/pengaturan?tab=preferensi');
    }

    public function updatePrivacy(): void
    {
        Auth::requireLogin();

        Database::run(
            'UPDATE mahasiswa SET is_profile_public = ?, is_online_visible = ?, message_permission = ?,
                portfolio_link = ?, github_link = ?, linkedin_link = ?, instagram_link = ?, updated_at = NOW() WHERE id = ?',
            [
                Request::boolean('is_profile_public') ? 1 : 0,
                Request::boolean('is_online_visible') ? 1 : 0,
                Request::input('message_permission', 'Semua orang'),
                Request::input('portfolio_link'),
                Request::input('github_link'),
                Request::input('linkedin_link'),
                Request::input('instagram_link'),
                $this->userId(),
            ]
        );

        Session::flash('success', 'Pengaturan privasi berhasil disimpan.');
        Request::redirect('/pengaturan?tab=privasi');
    }

    public function updatePassword(): void
    {
        Auth::requireLogin();

        $akun = Auth::user();
        $lama = (string) Request::input('current_password');
        $baru = (string) Request::input('password');

        if (!password_verify($lama, (string) $akun->password)) {
            $this->balik(['current_password' => 'Kata sandi saat ini tidak cocok.']);
        }

        $errors = Request::validate([
            'password' => 'required|min:6|confirmed',
        ]);
        if ($errors) {
            $this->balik($errors);
        }

        $hash = password_hash($baru, PASSWORD_DEFAULT);
        Database::run('UPDATE mahasiswa SET password = ?, updated_at = NOW() WHERE id = ?', [$hash, $this->userId()]);
        Database::run('UPDATE users SET password = ?, updated_at = NOW() WHERE id = (SELECT user_id FROM mahasiswa WHERE id = ?)', [$hash, $this->userId()]);

        Session::flash('success', 'Kata sandi berhasil diganti.');
        Request::redirect('/pengaturan?tab=sandi');
    }
}
