<?php
/**
 * Migrasi database: membuat semua tabel dari schema.sql lalu mengisi data contoh.
 * Jalankan: php database/migrate.php        (buat jika belum ada)
 *           php database/migrate.php --fresh (hapus semua tabel lebih dulu)
 */

$baseDir = dirname(__DIR__);
require_once $baseDir . '/app/helpers.php';
spl_autoload_register(function (string $class) use ($baseDir) {
    $file = $baseDir . '/app/' . $class . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

$config = require $baseDir . '/app/config.php';

// Koneksi tanpa nama database agar bisa membuat database baru.
$server = Database::connect([
    'host'     => $config['database']['host'],
    'port'     => $config['database']['port'],
    'name'     => '',
    'user'     => $config['database']['user'],
    'password' => $config['database']['password'],
    'charset'  => 'utf8mb4',
]);

if (!$server) {
    fwrite(STDERR, "Gagal terhubung ke MySQL. Pastikan server jalan (lihat README).\n");
    exit(1);
}

$dbName = $config['database']['name'];
$server->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$server->exec("USE `{$dbName}`");

if (in_array('--fresh', $argv, true)) {
    $server->exec('SET FOREIGN_KEY_CHECKS = 0');
    $tables = $server->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        $server->exec("DROP TABLE IF EXISTS `{$table}`");
    }
    $server->exec('SET FOREIGN_KEY_CHECKS = 1');
    echo "Semua tabel lama dihapus.\n";
}

// Jalankan schema.sql per statement.
$sql = file_get_contents($baseDir . '/database/schema.sql');
$server->exec($sql);
echo "Skema database siap: {$dbName}\n";

Database::boot($config['database']);

// ── Data contoh ──────────────────────────────────────────────────────────────
$already = (int) Database::value('SELECT COUNT(*) FROM mahasiswa');
if ($already > 0) {
    echo "Data contoh sudah ada ({$already} mahasiswa), seeding dilewati.\n";
    exit(0);
}

$hash = password_hash('password123', PASSWORD_DEFAULT);
$now = date('Y-m-d H:i:s');

$users = [
    // nama, username, email, program_studi, universitas, provinsi, topik_minat, bio, angkatan
    ['Nabil Faza Al-Musyaffa', 'nabil', 'nabil@smartfinder.test', 'Manajemen Informatika', 'Universitas Negeri Surabaya', 'Jawa Timur', 'Web Development,Basis Data,UI/UX', 'Mahasiswa D4 Manajemen Informatika yang suka membangun aplikasi web.', '2025'],
    ['Ayu Lestari', 'ayu', 'ayu@smartfinder.test', 'Sistem Informasi', 'Universitas Airlangga', 'Jawa Timur', 'Basis Data,Digital Marketing', 'Suka belajar bareng dan diskusi data.', '2024'],
    ['Bagas Pratama', 'bagas', 'bagas@smartfinder.test', 'Teknik Informatika', 'Institut Teknologi Sepuluh Nopember', 'Jawa Timur', 'Web Development,Cyber Security', 'Backend enthusiast, suka tantangan CTF.', '2024'],
    ['Citra Dewi', 'citra', 'citra@smartfinder.test', 'Desain Komunikasi Visual', 'Universitas Negeri Malang', 'Jawa Timur', 'Desain Grafis,UI/UX', 'Fokus di desain antarmuka dan ilustrasi digital.', '2025'],
    ['Dimas Saputra', 'dimas', 'dimas@smartfinder.test', 'Statistika', 'Universitas Brawijaya', 'Jawa Timur', 'Machine Learning,Basis Data', 'Belajar analisis data dan machine learning.', '2023'],
    ['Eka Putri', 'eka', 'eka@smartfinder.test', 'Manajemen', 'Universitas Jember', 'Jawa Timur', 'Digital Marketing,Bahasa Inggris', 'Tertarik pemasaran digital dan public speaking.', '2024'],
    ['Fajar Ramadhan', 'fajar', 'fajar@smartfinder.test', 'Teknik Komputer', 'Politeknik Elektronika Negeri Surabaya', 'Jawa Timur', 'Cyber Security,Web Development', 'Suka jaringan komputer dan keamanan sistem.', '2025'],
    ['Gita Anggraini', 'gita', 'gita@smartfinder.test', 'Pendidikan Bahasa Inggris', 'Universitas Negeri Surabaya', 'Jawa Timur', 'Bahasa Inggris,Desain Grafis', 'Aktif di komunitas debat bahasa Inggris.', '2023'],
];

$topicPool = ['Web Development', 'Basis Data', 'UI/UX', 'Machine Learning', 'Digital Marketing', 'Cyber Security', 'Bahasa Inggris', 'Desain Grafis', 'Manajemen Proyek'];
$jadwal = ['Senin pagi', 'Selasa siang', 'Rabu malam', 'Kamis sore', 'Jumat pagi', 'Sabtu pagi'];

$userIds = [];
foreach ($users as $i => $u) {
    [$nama, $username, $email, $prodi, $kampus, $provinsi, $topik, $bio, $angkatan] = $u;

    $userId = Database::insert(
        'INSERT INTO users (name, email, password, is_online, last_seen, created_at, updated_at) VALUES (?,?,?,?,?,?,?)',
        [$nama, $email, $hash, 0, $now, $now, $now]
    );
    $userIds[] = $userId;

    Database::insert(
        'INSERT INTO mahasiswa (user_id, nama, username, email, password, phone, jurusan, skill, minat_belajar,
            jadwal_kosong, program_studi, universitas, provinsi, topik_minat, keahlian_custom, bio, angkatan,
            profile_completed, is_profile_public, is_online_visible, message_permission, tingkat_kemampuan,
            waktu_belajar, created_at, updated_at)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
        [
            $userId, $nama, $username, $email, $hash, '0812' . random_int(10000000, 99999999),
            $prodi, $topik, $topik, $jadwal[$i % count($jadwal)],
            $prodi, $kampus, $provinsi, $topik, $topik, $bio, $angkatan,
            1, 1, 1, 'Semua orang', 'Menengah', 'Malam hari (19.00 - 22.00)',
            $now, $now,
        ]
    );
}

// Topik populer
$topics = [
    ['Web Development', 'code', '#0891b2', '#cffafe', 312],
    ['Basis Data', 'database', '#8b5cf6', '#ede9fe', 187],
    ['UI/UX', 'layout', '#db2777', '#fce7f3', 201],
    ['Machine Learning', 'cpu', '#2563EB', '#dbeafe', 264],
    ['Digital Marketing', 'trending-up', '#059669', '#d1fae5', 156],
    ['Cyber Security', 'shield-check', '#dc2626', '#fee2e2', 142],
    ['Bahasa Inggris', 'book', '#7c3aed', '#ede9fe', 198],
    ['Desain Grafis', 'layout', '#ea580c', '#ffedd5', 175],
];
foreach ($topics as $t) {
    Database::insert(
        'INSERT INTO learning_topics (nama, icon, color, bg, member, materi, created_at) VALUES (?,?,?,?,?,?,?)',
        [$t[0], $t[1], $t[2], $t[3], $t[4], (int) round($t[4] / 4), $now]
    );
}

// Postingan komunitas
$posts = [
    [$userIds[2], 'diskusi', 'Web Development', 'Tips struktur folder proyek PHP native', 'Saya biasa memisahkan folder app, public, views, dan database. Dengan cara ini file yang boleh diakses browser hanya ada di public/. Bagaimana struktur kalian?'],
    [$userIds[1], 'qa', 'Basis Data', 'Kapan sebaiknya pakai JOIN dibanding query terpisah?', 'Untuk relasi one-to-many sederhana saya masih bingung memilih antara JOIN atau dua query terpisah. Ada patokan praktisnya?'],
    [$userIds[3], 'materi', 'UI/UX', 'Checklist desain antarmuka untuk tugas kampus', 'Saya rangkum poin penting: hierarki visual, kontras teks minimal 4.5:1, jarak konsisten, dan navigasi yang bisa diprediksi.'],
    [$userIds[4], 'study_group', 'Machine Learning', 'Grup belajar dasar machine learning', 'Rencana belajar 4 minggu: regresi, klasifikasi, evaluasi model, lalu mini project. Jadwal Sabtu pagi.'],
    [$userIds[5], 'event', 'Digital Marketing', 'Webinar gratis: personal branding mahasiswa', 'Acara daring membahas cara membangun portofolio dan personal branding sejak semester awal.'],
    [$userIds[0], 'diskusi', 'Web Development', 'Belajar PHP native dulu atau langsung framework?', 'Dosen menyarankan memahami PHP native sebelum framework. Menurut saya ini masuk akal karena dasar seperti routing, session, dan query terasa lebih jelas.'],
    [$userIds[6], 'qa', 'Cyber Security', 'Cara aman menyimpan password di database', 'Gunakan password_hash() dan password_verify() bawaan PHP. Jangan pernah menyimpan password dalam bentuk teks biasa.'],
    [$userIds[7], 'diskusi', 'Bahasa Inggris', 'Latihan speaking 15 menit setiap hari', 'Saya coba rutin berbicara 15 menit setiap hari sambil merekam suara sendiri. Ada yang mau ikut tantangan ini?'],
];

$postIds = [];
foreach ($posts as $i => $p) {
    $time = date('Y-m-d H:i:s', strtotime("-" . ($i * 7 + 2) . " hours"));
    $postIds[] = Database::insert(
        'INSERT INTO community_posts (user_id, category, topic, title, body, event_date, group_schedule, created_at, updated_at)
         VALUES (?,?,?,?,?,?,?,?,?)',
        [
            $p[0], $p[1], $p[2], $p[3], $p[4],
            $p[1] === 'event' ? date('Y-m-d H:i:s', strtotime('+10 days')) : null,
            $p[1] === 'study_group' ? 'Setiap Sabtu, 09.00 - 11.00' : null,
            $time, $time,
        ]
    );
}

// Like + komentar contoh
foreach ($postIds as $i => $postId) {
    for ($j = 1; $j <= ($i % 4) + 1; $j++) {
        $liker = $userIds[($i + $j) % count($userIds)];
        Database::run('INSERT IGNORE INTO community_post_likes (post_id, user_id, created_at, updated_at) VALUES (?,?,?,?)', [$postId, $liker, $now, $now]);
    }
}
Database::run(
    'INSERT INTO community_post_comments (post_id, user_id, comment, created_at, updated_at) VALUES (?,?,?,?,?)',
    [$postIds[0], $userIds[3], 'Struktur ini yang saya pakai juga, jadi lebih aman.', $now, $now]
);

// Materi belajar
$materials = [
    [$userIds[0], 'Modul Dasar PHP Native', 'Web Development', 'pdf', 'Pengenalan variabel, fungsi, dan superglobals $_POST/$_GET.', null, 'https://www.php.net/manual/en/'],
    [$userIds[2], 'Slide Normalisasi Database', 'Basis Data', 'pdf', 'Normalisasi 1NF sampai 3NF beserta contoh kasus.', null, 'https://www.w3schools.com/sql/'],
    [$userIds[3], 'Rekaman Kelas Figma Dasar', 'UI/UX', 'video', 'Membuat komponen dan auto layout di Figma.', null, 'https://www.youtube.com/'],
    [$userIds[4], 'Notebook Regresi Linear', 'Machine Learning', 'link', 'Contoh regresi sederhana dengan Python.', null, 'https://scikit-learn.org/'],
];
foreach ($materials as $m) {
    Database::insert(
        'INSERT INTO materials (user_id, title, topic, type, description, file_path, url, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?)',
        [$m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $m[6], $now, $now]
    );
}

// Notifikasi contoh untuk user pertama
$notifs = [
    ['invitation', 'Undangan belajar baru', 'Ayu Lestari mengajakmu belajar Basis Data.', '/notifikasi', 0],
    ['like', 'Postinganmu disukai', 'Bagas Pratama menyukai postinganmu di komunitas.', '/komunitas', 0],
    ['comment', 'Komentar baru', 'Citra Dewi mengomentari diskusimu.', '/komunitas', 1],
];
foreach ($notifs as $n) {
    Database::insert(
        'INSERT INTO notifications (user_id, sender_id, type, title, message, target_url, is_read, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?)',
        [$userIds[0], $userIds[1], $n[0], $n[1], $n[2], $n[3], $n[4], $now, $now]
    );
}

// Percakapan pribadi contoh
$convId = Database::insert(
    'INSERT INTO conversations (user_one_id, user_two_id, last_message_at, created_at, updated_at) VALUES (?,?,?,?,?)',
    [$userIds[0], $userIds[1], $now, $now, $now]
);
Database::insert(
    'INSERT INTO messages (conversation_id, sender_id, receiver_id, message, is_read, created_at, updated_at) VALUES (?,?,?,?,?,?,?)',
    [$convId, $userIds[1], $userIds[0], 'Halo, mau belajar bareng basis data minggu ini?', 1, $now, $now]
);
Database::insert(
    'INSERT INTO messages (conversation_id, sender_id, receiver_id, message, is_read, created_at, updated_at) VALUES (?,?,?,?,?,?,?)',
    [$convId, $userIds[0], $userIds[1], 'Boleh, nanti saya kabari jadwalnya.', 0, $now, $now]
);

echo "Seeding selesai: " . count($users) . " mahasiswa, " . count($postIds) . " postingan komunitas.\n";
echo "Akun demo: nabil@smartfinder.test / password123\n";
