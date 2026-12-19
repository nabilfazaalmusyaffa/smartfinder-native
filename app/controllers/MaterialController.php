<?php
/**
 * Notifikasi, pengaturan akun, materi belajar, dan profil partner publik.
 */

class MaterialController extends Controller
{
    public function store(): void
    {
        Auth::requireLogin();

        $errors = Request::validate([
            'title' => 'required|max:255',
            'topic' => 'max:255',
            'type'  => 'required',
        ]);

        if ($errors) {
            $this->balik($errors);
        }

        $berkas = Request::file('file');
        $path = null;
        $namaAsli = null;

        if ($berkas) {
            $dir = dirname(__DIR__, 2) . '/public/assets/uploads/materi';
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $ext = strtolower(pathinfo((string) $berkas['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip', 'mp4'], true)) {
                $this->balik(['file' => 'Tipe berkas tidak diizinkan.']);
            }
            $namaSimpan = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($berkas['tmp_name'], $dir . '/' . $namaSimpan)) {
                $path = 'materi/' . $namaSimpan;
                $namaAsli = $berkas['name'];
            }
        }

        Database::run(
            'INSERT INTO materials (user_id, title, topic, type, description, file_path, file_name, url, created_at, updated_at)
             VALUES (?,?,?,?,?,?,?,?,NOW(),NOW())',
            [
                $this->userId(),
                Request::input('title'),
                Request::input('topic'),
                Request::input('type', 'pdf'),
                Request::input('description'),
                $path,
                $namaAsli,
                Request::input('url'),
            ]
        );

        $this->ke('/eksplor-topik', 'success', 'Materi berhasil diunggah.');
    }

    public function destroy(array $params): void
    {
        Auth::requireLogin();

        $material = Material::find($params['material'] ?? null);
        if (!$material) {
            $this->tolak('Materi tidak ditemukan.');
        }

        if ((int) $material->user_id !== $this->userId()) {
            $this->tolak('Kamu hanya bisa menghapus materimu sendiri.');
        }

        if ($material->file_path) {
            @unlink(dirname(__DIR__, 2) . '/public/assets/uploads/' . $material->file_path);
        }

        Database::run('DELETE FROM materials WHERE id = ?', [$material->id]);
        $this->ke('/eksplor-topik', 'success', 'Materi berhasil dihapus.');
    }
}
