<?php
/**
 * Komunitas: daftar postingan, detail, buat, hapus, serta interaksi
 * (suka, komentar, simpan, gabung study group, ikut event).
 */

class KomunitasController extends Controller
{
    // ── Daftar postingan ──────────────────────────────────────────────────────
    public function index(): void
    {
        Auth::requireLogin();

        $category = (string) (Request::input('category', 'semua') ?? 'semua');
        $topic = Request::input('topic');

        $sql = 'SELECT * FROM community_posts WHERE 1=1';
        $params = [];

        if ($category !== 'semua' && $category !== '') {
            $sql .= ' AND category = ?';
            $params[] = $category;
        }

        if ($topic) {
            $sql .= ' AND topic = ?';
            $params[] = $topic;
        }

        $sql .= ' ORDER BY created_at DESC';

        view('komunitas', [
            'title'    => 'Komunitas – Smart Finder',
            'posts'    => CommunityPost::hydrate(Database::all($sql, $params)),
            'category' => $category,
            'topic'    => $topic,
            'userId'   => $this->userId(),
        ], 'layouts.dashboard');
    }

    // ── Detail postingan ──────────────────────────────────────────────────────
    public function show(array $params): void
    {
        Auth::requireLogin();

        $post = CommunityPost::find($params['post'] ?? null);
        if (!$post) {
            $this->tolak('Postingan tidak ditemukan.');
        }

        view('komunitas-detail', [
            'title'  => $post->title . ' – Komunitas Smart Finder',
            'post'   => $post,
            'userId' => $this->userId(),
        ], 'layouts.dashboard');
    }

    // ── Simpan postingan baru ─────────────────────────────────────────────────
    public function store(): void
    {
        Auth::requireLogin();

        $kategori = (string) Request::input('category');
        $rules = [
            'category' => 'required',
            'title'    => 'required|max:255',
            'body'     => 'required',
            'topic'    => 'max:100',
        ];

        if ($kategori === 'event') {
            $rules['event_date'] = 'required';
        }
        if ($kategori === 'study_group') {
            $rules['group_schedule'] = 'required|max:255';
        }

        $errors = Request::validate($rules);
        if (!in_array($kategori, ['diskusi', 'qa', 'materi', 'study_group', 'event'], true)) {
            $errors['category'] = 'Kategori tidak valid.';
        }

        if ($errors) {
            $this->balik($errors, Request::all());
        }

        $now = date('Y-m-d H:i:s');
        $attachment = null;

        $file = Request::file('attachment');
        if ($file) {
            $attachment = $this->simpanBerkas($file, 'community');
        }

        $postId = Database::insert(
            'INSERT INTO community_posts (user_id, category, topic, title, body, attachment, event_date, group_schedule, created_at, updated_at)
             VALUES (?,?,?,?,?,?,?,?,?,?)',
            [
                $this->userId(),
                $kategori,
                Request::input('topic'),
                Request::input('title'),
                Request::input('body'),
                $attachment,
                $kategori === 'event' ? Request::input('event_date') : null,
                $kategori === 'study_group' ? Request::input('group_schedule') : null,
                $now,
                $now,
            ]
        );

        // Grup belajar otomatis mendapat ruang obrolan grup.
        if ($kategori === 'study_group') {
            $groupConversationId = Database::insert(
                'INSERT INTO group_conversations (study_group_post_id, name, description, created_by, last_message_at, created_at, updated_at)
                 VALUES (?,?,?,?,?,?,?)',
                [$postId, Request::input('title'), Str::limit((string) Request::input('body'), 255), $this->userId(), $now, $now]
            );

            Database::run(
                'INSERT INTO group_conversation_members (group_conversation_id, user_id, role, joined_at, created_at, updated_at)
                 VALUES (?,?,?,?,?,?)',
                [$groupConversationId, $this->userId(), 'admin', $now, $now, $now]
            );
        }

        $this->ke('/komunitas', 'success', 'Postingan berhasil dibuat!');
    }

    // ── Hapus postingan ───────────────────────────────────────────────────────
    public function destroy(array $params): void
    {
        Auth::requireLogin();

        $post = CommunityPost::find($params['post'] ?? null);
        if (!$post) {
            $this->tolak('Postingan tidak ditemukan.');
        }

        if ((int) $post->user_id !== $this->userId()) {
            $this->tolak('Kamu hanya bisa menghapus postingan milikmu sendiri.');
        }

        if ($post->attachment) {
            @unlink(dirname(__DIR__, 2) . '/public/assets/uploads/' . $post->attachment);
        }

        Database::run('DELETE FROM community_posts WHERE id = ?', [$post->id]);
        $this->ke('/komunitas', 'success', 'Postingan berhasil dihapus.');
    }

    // ── Suka ──────────────────────────────────────────────────────────────────
    public function like(array $params): void
    {
        Auth::requireLogin();

        $post = CommunityPost::find($params['post'] ?? null);
        if (!$post) {
            $this->tolak('Postingan tidak ditemukan.');
        }

        $ada = Database::value(
            'SELECT COUNT(*) FROM community_post_likes WHERE post_id = ? AND user_id = ?',
            [$post->id, $this->userId()]
        );

        if ((int) $ada) {
            Database::run('DELETE FROM community_post_likes WHERE post_id = ? AND user_id = ?', [$post->id, $this->userId()]);
        } else {
            Database::run('INSERT INTO community_post_likes (post_id, user_id, created_at, updated_at) VALUES (?,?,NOW(),NOW())', [$post->id, $this->userId()]);

            if ((int) $post->user_id !== $this->userId()) {
                $this->notifikasi(
                    (int) $post->user_id,
                    'community_like',
                    $this->namaSaya() . ' menyukai postingan kamu',
                    $post->title,
                    '/komunitas/' . $post->id
                );
            }
        }

        Request::back('/komunitas');
    }

    // ── Komentar ──────────────────────────────────────────────────────────────
    public function comment(array $params): void
    {
        Auth::requireLogin();

        $post = CommunityPost::find($params['post'] ?? null);
        if (!$post) {
            $this->tolak('Postingan tidak ditemukan.');
        }

        $errors = Request::validate(['comment' => 'required|max:2000']);
        if ($errors) {
            $this->balik($errors);
        }

        Database::run(
            'INSERT INTO community_post_comments (post_id, user_id, comment, created_at, updated_at) VALUES (?,?,?,NOW(),NOW())',
            [$post->id, $this->userId(), Request::input('comment')]
        );

        if ((int) $post->user_id !== $this->userId()) {
            $type = $post->category === 'qa' ? 'community_answer' : 'community_comment';
            $title = $post->category === 'qa'
                ? $this->namaSaya() . ' menjawab pertanyaan kamu'
                : $this->namaSaya() . ' mengomentari postingan kamu';

            $this->notifikasi((int) $post->user_id, $type, $title, Str::limit((string) Request::input('comment'), 100), '/komunitas/' . $post->id);
        }

        $this->ke('/komunitas/' . $post->id, 'success', 'Komentar berhasil ditambahkan!');
    }

    public function destroyComment(array $params): void
    {
        Auth::requireLogin();

        $comment = CommunityPostComment::find($params['comment'] ?? null);
        if (!$comment) {
            $this->tolak('Komentar tidak ditemukan.');
        }

        $post = CommunityPost::find($comment->post_id);
        $boleh = (int) $comment->user_id === $this->userId() || ($post && (int) $post->user_id === $this->userId());

        if (!$boleh) {
            $this->tolak('Kamu tidak berhak menghapus komentar ini.');
        }

        Database::run('DELETE FROM community_post_comments WHERE id = ?', [$comment->id]);
        Request::back('/komunitas');
    }

    // ── Simpan postingan ──────────────────────────────────────────────────────
    public function save(array $params): void
    {
        Auth::requireLogin();

        $post = CommunityPost::find($params['post'] ?? null);
        if (!$post) {
            $this->tolak('Postingan tidak ditemukan.');
        }

        $ada = Database::value('SELECT COUNT(*) FROM saved_posts WHERE post_id = ? AND user_id = ?', [$post->id, $this->userId()]);

        if ((int) $ada) {
            Database::run('DELETE FROM saved_posts WHERE post_id = ? AND user_id = ?', [$post->id, $this->userId()]);
            Session::flash('info', 'Postingan dihapus dari tersimpan.');
        } else {
            Database::run('INSERT INTO saved_posts (post_id, user_id, created_at, updated_at) VALUES (?,?,NOW(),NOW())', [$post->id, $this->userId()]);
            Session::flash('success', 'Postingan berhasil disimpan!');
        }

        Request::back('/komunitas');
    }

    // ── Gabung study group ────────────────────────────────────────────────────
    public function joinStudyGroup(array $params): void
    {
        Auth::requireLogin();

        $post = CommunityPost::find($params['post'] ?? null);
        if (!$post) {
            $this->tolak('Postingan tidak ditemukan.');
        }

        $grup = Database::first('SELECT * FROM group_conversations WHERE study_group_post_id = ? LIMIT 1', [$post->id]);
        $sudahAnggota = (int) Database::value(
            'SELECT COUNT(*) FROM study_group_members WHERE post_id = ? AND user_id = ?',
            [$post->id, $this->userId()]
        );

        if ($sudahAnggota) {
            if ($grup) {
                Database::run('INSERT IGNORE INTO group_conversation_members (group_conversation_id, user_id, role, joined_at, created_at, updated_at) VALUES (?,?,?,NOW(),NOW(),NOW())', [$grup['id'], $this->userId(), 'member']);
                Session::flash('info', 'Kamu sudah bergabung. Membuka obrolan grup...');
                Request::redirect('/obrolan/group/' . $grup['id']);
            }
            Session::flash('info', 'Kamu sudah bergabung di study group ini.');
            Request::back('/komunitas');
        }

        Database::run('INSERT INTO study_group_members (post_id, user_id, status, created_at, updated_at) VALUES (?,?,?,NOW(),NOW())', [$post->id, $this->userId(), 'joined']);

        if (!$grup) {
            $grupId = Database::insert(
                'INSERT INTO group_conversations (study_group_post_id, name, description, created_by, last_message_at, created_at, updated_at)
                 VALUES (?,?,?,?,NOW(),NOW(),NOW())',
                [$post->id, $post->title, Str::limit((string) $post->body, 255), $post->user_id]
            );
            Database::run('INSERT IGNORE INTO group_conversation_members (group_conversation_id, user_id, role, joined_at, created_at, updated_at) VALUES (?,?,?,NOW(),NOW(),NOW())', [$grupId, $post->user_id, 'admin']);

            $anggotaLain = Database::all('SELECT user_id FROM study_group_members WHERE post_id = ? AND user_id <> ?', [$post->id, $post->user_id]);
            foreach ($anggotaLain as $anggota) {
                Database::run('INSERT IGNORE INTO group_conversation_members (group_conversation_id, user_id, role, joined_at, created_at, updated_at) VALUES (?,?,?,NOW(),NOW(),NOW())', [$grupId, $anggota['user_id'], 'member']);
            }

            $grup = Database::first('SELECT * FROM group_conversations WHERE id = ?', [$grupId]);
        }

        $sebelum = (int) Database::value(
            'SELECT COUNT(*) FROM group_conversation_members WHERE group_conversation_id = ? AND user_id = ?',
            [$grup['id'], $this->userId()]
        );

        Database::run('INSERT IGNORE INTO group_conversation_members (group_conversation_id, user_id, role, joined_at, created_at, updated_at) VALUES (?,?,?,NOW(),NOW(),NOW())', [$grup['id'], $this->userId(), 'member']);

        if (!$sebelum) {
            Database::run(
                'INSERT INTO group_messages (group_conversation_id, sender_id, type, message, created_at, updated_at) VALUES (?,?,?,?,NOW(),NOW())',
                [$grup['id'], null, 'system_joined', $this->namaSaya() . ' baru saja bergabung']
            );
        }

        if ((int) $post->user_id !== $this->userId()) {
            $this->notifikasi((int) $post->user_id, 'study_group_join', $this->namaSaya() . ' bergabung ke study group kamu', $post->title, '/obrolan/group/' . $grup['id']);
        }

        Session::flash('success', 'Berhasil bergabung ke study group!');
        Request::redirect('/obrolan/group/' . $grup['id']);
    }

    // ── Ikut event ────────────────────────────────────────────────────────────
    public function joinEvent(array $params): void
    {
        Auth::requireLogin();

        $post = CommunityPost::find($params['post'] ?? null);
        if (!$post) {
            $this->tolak('Postingan tidak ditemukan.');
        }

        $ada = (int) Database::value('SELECT COUNT(*) FROM event_participants WHERE post_id = ? AND user_id = ?', [$post->id, $this->userId()]);
        if ($ada) {
            Session::flash('info', 'Kamu sudah terdaftar di event ini.');
            Request::back('/komunitas');
        }

        Database::run('INSERT INTO event_participants (post_id, user_id, created_at, updated_at) VALUES (?,?,NOW(),NOW())', [$post->id, $this->userId()]);

        if ((int) $post->user_id !== $this->userId()) {
            $this->notifikasi((int) $post->user_id, 'event_join', $this->namaSaya() . ' mengikuti event kamu', $post->title, '/komunitas/' . $post->id);
        }

        Session::flash('success', 'Berhasil mendaftar ke event!');
        Request::back('/komunitas');
    }

    // ── Helper internal ───────────────────────────────────────────────────────
    protected function namaSaya(): string
    {
        $akun = Auth::user();

        return $akun->nama ?? 'Pengguna';
    }

    protected function notifikasi(int $userId, string $type, string $title, string $message, string $url): void
    {
        Database::run(
            'INSERT INTO notifications (user_id, sender_id, type, title, message, target_url, is_read, created_at, updated_at)
             VALUES (?,?,?,?,?,?,0,NOW(),NOW())',
            [$userId, $this->userId(), $type, $title, $message, $url]
        );
    }

    /** Simpan berkas unggahan ke public/assets/uploads/<folder>. */
    protected function simpanBerkas(array $file, string $folder): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return null;
        }

        $dir = dirname(__DIR__, 2) . '/public/assets/uploads/' . $folder;
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip', 'jpg', 'jpeg', 'png', 'webp', 'mp4', 'mov'];
        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $nama = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $nama)) {
            return null;
        }

        return $folder . '/' . $nama;
    }
}
