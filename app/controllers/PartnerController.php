<?php
/**
 * Notifikasi, pengaturan akun, materi belajar, dan profil partner publik.
 */

class PartnerController extends Controller
{
    public function show(array $params): void
    {
        Auth::requireLogin();

        $user = User::find($params['user'] ?? null);
        if (!$user) {
            $this->tolak('Partner tidak ditemukan.');
        }

        $row = Database::first('SELECT * FROM mahasiswa WHERE user_id = ? LIMIT 1', [$user->id]);
        $mahasiswa = $row ? new Mahasiswa($row) : null;
        $isPublic = !$mahasiswa || (int) $mahasiswa->is_profile_public === 1 || (int) $user->id === $this->userId();

        view('partner-profil', [
            'title'     => ($mahasiswa->nama ?? $user->name) . ' – Profil Partner',
            'user'      => $user,
            'mahasiswa' => $mahasiswa,
            'isPublic'  => $isPublic,
        ], 'layouts.dashboard');
    }

    public function invite(array $params): void
    {
        Auth::requireLogin();

        $user = User::find($params['user'] ?? null);
        if (!$user) {
            $this->tolak('Partner tidak ditemukan.');
        }

        $errors = Request::validate([
            'topic'   => 'required|max:255',
            'message' => 'max:1000',
        ]);

        if ($errors) {
            $this->balik($errors);
        }

        Database::run(
            'INSERT INTO study_invitations (sender_id, receiver_id, topic, message, status, created_at, updated_at)
             VALUES (?,?,?,?,?,NOW(),NOW())',
            [$this->userId(), $user->id, Request::input('topic'), Request::input('message'), 'pending']
        );

        Database::run(
            'INSERT INTO notifications (user_id, sender_id, type, title, message, target_url, is_read, created_at, updated_at)
             VALUES (?,?,?,?,?,?,0,NOW(),NOW())',
            [
                $user->id,
                $this->userId(),
                'invitation',
                (Auth::user()->nama ?? 'Seseorang') . ' mengajakmu belajar',
                Request::input('topic'),
                '/notifikasi',
            ]
        );

        Session::flash('success', 'Undangan belajar berhasil dikirim.');
        Request::back('/cari-partner');
    }
}
