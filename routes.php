<?php
/**
 * Tabel route aplikasi. Format:
 *   Router::get('/path', [Controller::class, 'method'], 'nama.route');
 * Path dinamis memakai {nama} dan diteruskan ke controller sebagai array $params.
 */

// ── Publik ───────────────────────────────────────────────────────────────────
Router::get('/', [MahasiswaController::class, 'home'], 'home');
Router::get('/login', [MahasiswaController::class, 'loginForm'], 'login');
Router::post('/login', [MahasiswaController::class, 'loginProses'], 'login.process');
Router::post('/logout', [MahasiswaController::class, 'logout'], 'logout');
Router::get('/daftar', [MahasiswaController::class, 'daftarForm'], 'daftar');
Router::post('/daftar', [MahasiswaController::class, 'daftarSimpan'], 'daftar.store');

// Lupa sandi (kode OTP)
Router::get('/lupa-sandi', [MahasiswaController::class, 'lupaSandi'], 'password.forgot');
Router::post('/lupa-sandi', [MahasiswaController::class, 'kirimKode'], 'password.send');
Router::get('/verifikasi-kode', [MahasiswaController::class, 'verifikasiForm'], 'verify.code');
Router::post('/verifikasi-kode', [MahasiswaController::class, 'verifikasiProses'], 'verify.process');
Router::get('/ganti-sandi', [MahasiswaController::class, 'gantiSandiForm'], 'password.change');
Router::post('/ganti-sandi', [MahasiswaController::class, 'gantiSandiProses'], 'password.update');
Router::get('/reset-berhasil', [MahasiswaController::class, 'resetBerhasil'], 'reset.success');

// Login Google (simulasi pilih akun, tanpa OAuth)
Router::get('/auth/google', [MahasiswaController::class, 'googleLogin'], 'google.redirect');
Router::post('/auth/google', [MahasiswaController::class, 'googlePilihAkun'], 'google.callback');

// ── Wajib login ──────────────────────────────────────────────────────────────
Router::get('/dashboard', [MahasiswaController::class, 'dashboard'], 'dashboard');
Router::get('/profil', [MahasiswaController::class, 'profil'], 'profil.saya');
Router::get('/lengkapi-profil', [MahasiswaController::class, 'lengkapiProfil'], 'profil.lengkapi');
Router::post('/lengkapi-profil', [MahasiswaController::class, 'simpanProfil'], 'profil.simpan');
Router::post('/user/heartbeat', [MahasiswaController::class, 'heartbeat'], 'user.heartbeat');

Router::get('/cari-partner', [MahasiswaController::class, 'cariPartner'], 'cari.partner');
Router::get('/cari-teman', [MahasiswaController::class, 'cariTeman'], 'cari.teman');
Router::get('/eksplor-topik', [MahasiswaController::class, 'eksplorTopik'], 'eksplor.topik');

// Pengaturan
Router::get('/pengaturan', [PengaturanController::class, 'index'], 'pengaturan');
Router::patch('/pengaturan/akun', [PengaturanController::class, 'updateAccount'], 'pengaturan.akun');
Router::patch('/pengaturan/preferensi', [PengaturanController::class, 'updatePreferences'], 'pengaturan.preferensi');
Router::patch('/pengaturan/privasi', [PengaturanController::class, 'updatePrivacy'], 'pengaturan.privasi');
Router::patch('/pengaturan/sandi', [PengaturanController::class, 'updatePassword'], 'pengaturan.sandi');

// Notifikasi
Router::get('/notifikasi', [NotifikasiController::class, 'index'], 'notifikasi');
Router::patch('/notifikasi/read-all', [NotifikasiController::class, 'markAllRead'], 'notifikasi.readAll');
Router::patch('/notifikasi/{id}/read', [NotifikasiController::class, 'markAsRead'], 'notifikasi.read');

// Materi
Router::post('/materials', [MaterialController::class, 'store'], 'materials.store');
Router::delete('/materials/{material}', [MaterialController::class, 'destroy'], 'materials.destroy');

// Komunitas
Router::get('/komunitas', [KomunitasController::class, 'index'], 'community.index');
Router::post('/komunitas', [KomunitasController::class, 'store'], 'community.store');
Router::get('/komunitas/{post}', [KomunitasController::class, 'show'], 'community.show');
Router::delete('/komunitas/{post}', [KomunitasController::class, 'destroy'], 'community.destroy');
Router::post('/komunitas/{post}/like', [KomunitasController::class, 'like'], 'community.like');
Router::post('/komunitas/{post}/comment', [KomunitasController::class, 'comment'], 'community.comment');
Router::delete('/komunitas/comments/{comment}', [KomunitasController::class, 'destroyComment'], 'community.comments.destroy');
Router::post('/komunitas/{post}/save', [KomunitasController::class, 'save'], 'community.save');
Router::post('/komunitas/{post}/join-study-group', [KomunitasController::class, 'joinStudyGroup'], 'community.joinStudyGroup');
Router::post('/komunitas/{post}/join-event', [KomunitasController::class, 'joinEvent'], 'community.joinEvent');

// Partner publik
Router::get('/partners/{user}', [PartnerController::class, 'show'], 'partners.show');
Router::post('/partners/{user}/invite', [PartnerController::class, 'invite'], 'partners.invite');

// Obrolan pribadi
Router::get('/obrolan', [ChatController::class, 'index'], 'obrolan');
Router::get('/obrolan/statuses', [ChatController::class, 'statuses'], 'obrolan.statuses');
Router::get('/obrolan/{chatId}', [ChatController::class, 'index'], 'obrolan.show');
Router::post('/obrolan/{chatId}/send', [ChatController::class, 'send'], 'obrolan.send');
Router::post('/obrolan/start/{user}', [ChatController::class, 'start'], 'obrolan.start');
Router::delete('/obrolan/messages/{message}', [ChatController::class, 'destroyMessage'], 'chat.messages.destroy');

// Obrolan grup
Router::get('/obrolan/group/{groupConversation}', [ChatController::class, 'groupShow'], 'group-chat.show');
Router::post('/obrolan/group/{groupConversation}/send', [ChatController::class, 'groupSend'], 'group-chat.send');
Router::post('/obrolan/group/{groupConversation}/leave', [ChatController::class, 'groupLeave'], 'group-chat.leave');
Router::delete('/obrolan/group/messages/{message}', [ChatController::class, 'groupDestroyMessage'], 'group-chat.messages.destroy');
