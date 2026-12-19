<?php
/**
 * Notifikasi, pengaturan akun, materi belajar, dan profil partner publik.
 */

class NotifikasiController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $filter = (string) (Request::input('filter', 'semua') ?? 'semua');

        $sql = 'SELECT * FROM notifications WHERE user_id = ?';
        $params = [$this->userId()];

        if (in_array($filter, ['belum', 'dibaca'], true)) {
            $sql .= ' AND is_read = ' . ($filter === 'belum' ? '0' : '1');
        }

        $sql .= ' ORDER BY created_at DESC';

        $rows = Notification::hydrate(Database::all($sql, $params));

        // Pisahkan notifikasi hari ini dan sebelumnya seperti tampilan aslinya.
        $today = [];
        $earlier = [];
        foreach ($rows as $n) {
            if ($n->created_at && $n->created_at->isToday()) {
                $today[] = $n;
            } else {
                $earlier[] = $n;
            }
        }

        view('notifikasi', [
            'title'               => 'Notifikasi – Smart Finder',
            'todayNotifications'  => $today,
            'earlierNotifications' => $earlier,
            'filter'              => $filter,
        ], 'layouts.dashboard');
    }

    public function markAsRead(array $params): void
    {
        Auth::requireLogin();

        Database::run(
            'UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = ? AND user_id = ?',
            [$params['id'] ?? 0, $this->userId()]
        );
        Request::back('/notifikasi');
    }

    public function markAllRead(): void
    {
        Auth::requireLogin();

        Database::run(
            'UPDATE notifications SET is_read = 1, read_at = NOW() WHERE user_id = ? AND is_read = 0',
            [$this->userId()]
        );
        Session::flash('success', 'Semua notifikasi ditandai sudah dibaca.');
        Request::redirect('/notifikasi');
    }
}
