<?php
/**
 * Obrolan pribadi dan grup: daftar percakapan, kirim pesan, mulai obrolan,
 * hapus pesan, keluar dari grup, serta endpoint status online.
 */

class ChatController extends Controller
{
    // ── Halaman obrolan (opsional membuka satu percakapan) ────────────────────
    public function index(array $params = []): void
    {
        Auth::requireLogin();

        $userId = $this->userId();
        $conversationId = $params['chatId'] ?? null;

        $conversations = Conversation::hydrate(Database::all(
            'SELECT * FROM conversations WHERE user_one_id = ? OR user_two_id = ?
             ORDER BY COALESCE(last_message_at, created_at) DESC',
            [$userId, $userId]
        ));

        foreach ($conversations as $conv) {
            $conv->setRelation('unread_count', (int) Database::value(
                'SELECT COUNT(*) FROM messages WHERE conversation_id = ? AND receiver_id = ? AND is_read = 0',
                [$conv->id, $userId]
            ));
        }

        $groupConversations = GroupConversation::hydrate(Database::all(
            'SELECT g.* FROM group_conversations g
             JOIN group_conversation_members m ON m.group_conversation_id = g.id
             WHERE m.user_id = ? ORDER BY COALESCE(g.last_message_at, g.created_at) DESC',
            [$userId]
        ));

        $activeConversation = null;
        $messages = [];
        $partner = null;

        if ($conversationId) {
            $activeConversation = Database::first(
                'SELECT * FROM conversations WHERE id = ? AND (user_one_id = ? OR user_two_id = ?) LIMIT 1',
                [$conversationId, $userId, $userId]
            );

            if ($activeConversation) {
                Database::run(
                    'UPDATE messages SET is_read = 1, read_at = NOW() WHERE conversation_id = ? AND receiver_id = ? AND is_read = 0',
                    [$activeConversation['id'], $userId]
                );

                $messages = Message::hydrate(Database::all(
                    'SELECT * FROM messages WHERE conversation_id = ? ORDER BY created_at ASC',
                    [$activeConversation['id']]
                ));

                $lawanId = (int) $activeConversation['user_one_id'] === $userId
                    ? (int) $activeConversation['user_two_id']
                    : (int) $activeConversation['user_one_id'];
                $partner = User::find($lawanId);

                $activeConversation = new Conversation($activeConversation);
            }
        }

        view('obrolan', [
            'title'              => 'Obrolan – Smart Finder',
            'conversations'      => $conversations,
            'groupConversations' => $groupConversations,
            'activeConversation' => $activeConversation,
            'messages'           => $messages,
            'partner'            => $partner,
            'user'               => Auth::user(),
        ], 'layouts.dashboard');
    }

    // ── Kirim pesan pribadi ───────────────────────────────────────────────────
    public function send(array $params): void
    {
        Auth::requireLogin();

        $userId = $this->userId();
        $conversation = Database::first(
            'SELECT * FROM conversations WHERE id = ? AND (user_one_id = ? OR user_two_id = ?) LIMIT 1',
            [$params['chatId'] ?? 0, $userId, $userId]
        );

        if (!$conversation) {
            $this->tolak('Percakapan tidak ditemukan.');
        }

        $pesan = trim((string) Request::input('message'));
        $file = Request::file('attachment');

        if ($pesan === '' && !$file) {
            $this->balik(['message' => 'Tulis pesan atau pilih file terlebih dahulu.']);
        }

        if (mb_strlen($pesan) > 5000) {
            $this->balik(['message' => 'Pesan maksimal 5000 karakter.']);
        }

        $lampiran = null;
        if ($file) {
            $lampiran = $this->simpanLampiran($file);
        }

        $penerima = (int) $conversation['user_one_id'] === $userId
            ? (int) $conversation['user_two_id']
            : (int) $conversation['user_one_id'];

        Database::run(
            'INSERT INTO messages (conversation_id, sender_id, receiver_id, message, attachment, is_read, created_at, updated_at)
             VALUES (?,?,?,?,?,0,NOW(),NOW())',
            [$conversation['id'], $userId, $penerima, $pesan, $lampiran]
        );

        Database::run('UPDATE conversations SET last_message_at = NOW(), updated_at = NOW() WHERE id = ?', [$conversation['id']]);

        if ($lampiran) {
            $this->notifikasi($penerima, 'chat_file', $this->namaSaya() . ' mengirim file di obrolan', basename($lampiran), '/obrolan/' . $conversation['id']);
        }

        Request::redirect('/obrolan/' . $conversation['id']);
    }

    // ── Mulai obrolan dengan partner ──────────────────────────────────────────
    public function start(array $params): void
    {
        Auth::requireLogin();

        $userId = $this->userId();
        $lawanId = (int) ($params['user'] ?? 0);

        if ($lawanId === $userId) {
            $this->balik(['message' => 'Anda tidak bisa memulai obrolan dengan diri sendiri.']);
        }

        $ada = Database::first(
            'SELECT * FROM conversations WHERE (user_one_id = ? AND user_two_id = ?) OR (user_one_id = ? AND user_two_id = ?) LIMIT 1',
            [$userId, $lawanId, $lawanId, $userId]
        );

        if (!$ada) {
            $id = Database::insert(
                'INSERT INTO conversations (user_one_id, user_two_id, last_message_at, created_at, updated_at) VALUES (?,?,NOW(),NOW(),NOW())',
                [$userId, $lawanId]
            );
            Request::redirect('/obrolan/' . $id);
        }

        Request::redirect('/obrolan/' . $ada['id']);
    }

    // ── Hapus pesan pribadi ───────────────────────────────────────────────────
    public function destroyMessage(array $params): void
    {
        Auth::requireLogin();

        $message = Message::find($params['message'] ?? null);
        if (!$message) {
            $this->tolak('Pesan tidak ditemukan.');
        }

        if ((int) $message->sender_id !== $this->userId()) {
            $this->tolak('Kamu hanya bisa menghapus pesanmu sendiri.');
        }

        if ($message->attachment) {
            @unlink(dirname(__DIR__, 2) . '/public/assets/uploads/' . $message->attachment);
        }

        Database::run('DELETE FROM messages WHERE id = ?', [$message->id]);
        Session::flash('success', 'Pesan berhasil dihapus.');
        Request::back('/obrolan');
    }

    // ── Status online partner (dipanggil JavaScript) ──────────────────────────
    public function statuses(): void
    {
        header('Content-Type: application/json');

        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode([]);
            return;
        }

        $userId = $this->userId();
        $rows = Database::all(
            'SELECT DISTINCT u.id, u.is_online, u.last_seen FROM users u
             JOIN conversations c ON (c.user_one_id = u.id OR c.user_two_id = u.id)
             WHERE (c.user_one_id = ? OR c.user_two_id = ?) AND u.id <> ?',
            [$userId, $userId, $userId]
        );

        $statuses = [];
        foreach ($rows as $row) {
            $online = (int) $row['is_online'] === 1
                && $row['last_seen'] !== null
                && strtotime((string) $row['last_seen']) > time() - 300;
            $statuses[(int) $row['id']] = $online ? 'online' : 'offline';
        }

        echo json_encode($statuses);
    }

    // ── Grup: buka ruang obrolan ──────────────────────────────────────────────
    public function groupShow(array $params): void
    {
        Auth::requireLogin();

        $group = GroupConversation::find($params['groupConversation'] ?? null);
        if (!$group) {
            $this->tolak('Grup tidak ditemukan.');
        }

        $anggota = (int) Database::value(
            'SELECT COUNT(*) FROM group_conversation_members WHERE group_conversation_id = ? AND user_id = ?',
            [$group->id, $this->userId()]
        );

        if (!$anggota) {
            $this->tolak('Kamu bukan anggota grup ini.');
        }

        $messages = GroupMessage::hydrate(Database::all(
            'SELECT * FROM group_messages WHERE group_conversation_id = ? ORDER BY created_at ASC',
            [$group->id]
        ));

        $members = GroupConversationMember::hydrate(Database::all(
            'SELECT * FROM group_conversation_members WHERE group_conversation_id = ?',
            [$group->id]
        ));

        // Sidebar: percakapan pribadi dan grup lain milik pengguna.
        $personalConversations = Conversation::hydrate(Database::all(
            'SELECT * FROM conversations WHERE user_one_id = ? OR user_two_id = ?
             ORDER BY COALESCE(last_message_at, created_at) DESC',
            [$this->userId(), $this->userId()]
        ));
        foreach ($personalConversations as $conv) {
            $conv->setRelation('unread_count', (int) Database::value(
                'SELECT COUNT(*) FROM messages WHERE conversation_id = ? AND receiver_id = ? AND is_read = 0',
                [$conv->id, $this->userId()]
            ));
        }

        $groupConversations = GroupConversation::hydrate(Database::all(
            'SELECT g.* FROM group_conversations g
             JOIN group_conversation_members m ON m.group_conversation_id = g.id
             WHERE m.user_id = ? ORDER BY COALESCE(g.last_message_at, g.created_at) DESC',
            [$this->userId()]
        ));

        view('group-chat', [
            'title'                  => $group->name . ' – Obrolan Grup',
            'groupConversation'      => $group,
            'messages'               => $messages,
            'members'                => $members,
            'personalConversations'  => $personalConversations,
            'groupConversations'     => $groupConversations,
            'user'                   => Auth::user(),
        ], 'layouts.dashboard');
    }

    // ── Grup: kirim pesan ─────────────────────────────────────────────────────
    public function groupSend(array $params): void
    {
        Auth::requireLogin();

        $group = GroupConversation::find($params['groupConversation'] ?? null);
        if (!$group) {
            $this->tolak('Grup tidak ditemukan.');
        }

        $anggota = (int) Database::value(
            'SELECT COUNT(*) FROM group_conversation_members WHERE group_conversation_id = ? AND user_id = ?',
            [$group->id, $this->userId()]
        );

        if (!$anggota) {
            $this->tolak('Kamu bukan anggota grup ini.');
        }

        $pesan = trim((string) Request::input('message'));
        $file = Request::file('attachment');

        if ($pesan === '' && !$file) {
            $this->balik(['message' => 'Tulis pesan atau pilih file terlebih dahulu.']);
        }

        $lampiran = $file ? $this->simpanLampiran($file) : null;

        Database::run(
            'INSERT INTO group_messages (group_conversation_id, sender_id, type, message, attachment, created_at, updated_at)
             VALUES (?,?,?,?,?,NOW(),NOW())',
            [$group->id, $this->userId(), 'text', $pesan, $lampiran]
        );

        Database::run('UPDATE group_conversations SET last_message_at = NOW(), updated_at = NOW() WHERE id = ?', [$group->id]);

        $lain = Database::all(
            'SELECT user_id FROM group_conversation_members WHERE group_conversation_id = ? AND user_id <> ?',
            [$group->id, $this->userId()]
        );
        foreach ($lain as $row) {
            $title = $lampiran
                ? $this->namaSaya() . ' mengirim file di ' . $group->name
                : $this->namaSaya() . ' mengirim pesan di ' . $group->name;
            $this->notifikasi((int) $row['user_id'], 'group_message', $title, $lampiran ? basename($lampiran) : Str::limit($pesan, 100), '/obrolan/group/' . $group->id);
        }

        Request::redirect('/obrolan/group/' . $group->id);
    }

    // ── Grup: hapus pesan (pengirim atau admin) ───────────────────────────────
    public function groupDestroyMessage(array $params): void
    {
        Auth::requireLogin();

        $message = GroupMessage::find($params['message'] ?? null);
        if (!$message) {
            $this->tolak('Pesan tidak ditemukan.');
        }

        $isPengirim = (int) $message->sender_id === $this->userId();
        $isAdmin = (int) Database::value(
            'SELECT COUNT(*) FROM group_conversation_members WHERE group_conversation_id = ? AND user_id = ? AND role = "admin"',
            [$message->group_conversation_id, $this->userId()]
        ) > 0;

        if (!$isPengirim && !$isAdmin) {
            $this->tolak('Kamu tidak berhak menghapus pesan ini.');
        }

        if ($message->attachment) {
            @unlink(dirname(__DIR__, 2) . '/public/assets/uploads/' . $message->attachment);
        }

        Database::run('DELETE FROM group_messages WHERE id = ?', [$message->id]);
        Session::flash('success', 'Pesan grup berhasil dihapus.');
        Request::back('/obrolan');
    }

    // ── Grup: keluar ──────────────────────────────────────────────────────────
    public function groupLeave(array $params): void
    {
        Auth::requireLogin();

        $group = GroupConversation::find($params['groupConversation'] ?? null);
        if (!$group) {
            $this->tolak('Grup tidak ditemukan.');
        }

        Database::run(
            'INSERT INTO group_messages (group_conversation_id, sender_id, type, message, created_at, updated_at) VALUES (?,?,?,?,NOW(),NOW())',
            [$group->id, null, 'system_left', $this->namaSaya() . ' baru saja keluar']
        );

        Database::run(
            'DELETE FROM group_conversation_members WHERE group_conversation_id = ? AND user_id = ?',
            [$group->id, $this->userId()]
        );

        if ($group->study_group_post_id) {
            Database::run(
                'DELETE FROM study_group_members WHERE post_id = ? AND user_id = ?',
                [$group->study_group_post_id, $this->userId()]
            );
        }

        Session::flash('success', 'Berhasil keluar dari grup.');
        Request::redirect('/obrolan');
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

    /** Simpan lampiran obrolan ke public/assets/uploads/chat. */
    protected function simpanLampiran(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return null;
        }

        $dir = dirname(__DIR__, 2) . '/public/assets/uploads/chat';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip', 'jpg', 'jpeg', 'png', 'webp', 'mp4', 'mov', 'avi', 'mkv'];
        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $nama = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $nama)) {
            return null;
        }

        return 'chat/' . $nama;
    }
}
