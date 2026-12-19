<?php
/**
 * Controller dasar: helper kecil yang dipakai semua controller.
 */

class Controller
{
    /** Akun yang sedang login (objek Mahasiswa). */
    protected function akun(): ?Mahasiswa
    {
        return Auth::user();
    }

    /** ID akun (tabel users) untuk relasi postingan/percakapan. */
    protected function userId(): ?int
    {
        return Auth::id();
    }

    /** Profil mahasiswa milik akun yang login. */
    protected function mahasiswa(): ?Mahasiswa
    {
        return Auth::user();
    }

    /** Redirect dengan pesan sukses. */
    protected function ke(string $url, string $key = 'success', string $message = ''): void
    {
        if ($message !== '') {
            Session::flash($key, $message);
        }
        Request::redirect($url);
    }

    /** Redirect kembali dengan error validasi. */
    protected function balik(array $errors = [], array $input = []): void
    {
        if ($errors) {
            Session::setErrors($errors);
        }
        if ($input) {
            Session::flashInput($input);
        }
        Request::back();
    }

    /** 403 sederhana. */
    protected function tolak(string $pesan = 'Akses ditolak.'): void
    {
        http_response_code(403);
        view('errors.403', ['title' => 'Akses ditolak', 'pesan' => $pesan], 'layouts.blank');
        exit;
    }

    /** Topik populer dinamis untuk dashboard/eksplor. */
    protected function topikPopuler(int $limit = 6): array
    {
        $rows = Database::all(
            'SELECT topic AS nama, COUNT(*) AS jumlah FROM community_posts WHERE topic IS NOT NULL AND topic <> "" GROUP BY topic ORDER BY jumlah DESC LIMIT ' . (int) $limit
        );

        if (!$rows) {
            $rows = array_map(fn($t) => ['nama' => $t['nama'], 'jumlah' => $t['member']], Database::all('SELECT * FROM learning_topics LIMIT ' . (int) $limit));
        }

        $meta = [
            'machine learning' => ['cpu', '#2563EB', '#dbeafe'],
            'web dev'          => ['code', '#0891b2', '#cffafe'],
            'website'          => ['code', '#0891b2', '#cffafe'],
            'desain'           => ['layout', '#db2777', '#fce7f3'],
            'ui/ux'            => ['layout', '#db2777', '#fce7f3'],
            'marketing'        => ['trending-up', '#059669', '#d1fae5'],
            'bisnis'           => ['trending-up', '#059669', '#d1fae5'],
            'basis data'       => ['database', '#8b5cf6', '#ede9fe'],
            'database'         => ['database', '#8b5cf6', '#ede9fe'],
            'cyber'            => ['shield-check', '#dc2626', '#fee2e2'],
            'security'         => ['shield-check', '#dc2626', '#fee2e2'],
            'manajemen'        => ['briefcase', '#ea580c', '#ffedd5'],
            'bahasa'           => ['book', '#7c3aed', '#ede9fe'],
        ];

        $topik = [];
        foreach ($rows as $row) {
            $nama = $row['nama'];
            $jumlah = (int) $row['jumlah'];
            [$icon, $color, $bg] = ['book', '#7c3aed', '#ede9fe'];

            foreach ($meta as $kata => $style) {
                if (str_contains(strtolower($nama), $kata)) {
                    [$icon, $color, $bg] = $style;
                    break;
                }
            }

            $topik[] = [
                'nama'   => $nama,
                'icon'   => $icon,
                'color'  => $color,
                'bg'     => $bg,
                'member' => $jumlah * 3 + 12,
                'materi' => $jumlah,
                'count'  => $jumlah,
            ];
        }

        return $topik;
    }
}
