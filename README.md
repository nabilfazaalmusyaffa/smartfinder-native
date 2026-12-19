# SmartFinder — PHP Native (tanpa framework)

Implementasi ulang **SmartFinder** dengan tampilan identik versi Laravel, tetapi **tanpa framework PHP**.
Hanya HTML, CSS, JavaScript, dan PHP murni + MySQL (PDO). Tidak ada framework, tidak ada Blade,
tidak ada ORM. Composer dipakai hanya sebagai *package manager* (autoload + metadata proyek),
bukan untuk menarik framework.

Proyek lama (`~/smart-finder-mahasiswa`, Laravel) **tidak diubah sama sekali** — tidak ada satu berkas pun
yang diedit, dan status git-nya tetap bersih seperti commit terakhir. Folder ini adalah proyek terpisah
yang berdiri sendiri dan bisa dikumpulkan untuk UAS Pemrograman Web.

| Folder | Isi | Dipakai untuk UAS? |
| --- | --- | --- |
| `~/smart-finder-mahasiswa` | SmartFinder asli (Laravel) | Tidak — hanya rujukan tampilan, tidak diubah |
| `~/SmartFinder-Original-Copy` | Salinan cadangan utuh versi Laravel | Tidak — cadangan saja |
| `~/SmartFinder-Native` | Proyek ini: PHP native tanpa framework | Ya |

Tidak ada saling ketergantungan: aplikasi ini tidak membaca berkas dari dua folder di atas,
sehingga bisa di-zip dan dijalankan sendiri di komputer lain.

---

## 1. Cara menjalankan

Prasyarat: **PHP 8.1+** (ekstensi `pdo_mysql`) dan **MySQL/MariaDB** yang sedang berjalan.

```bash
cd ~/SmartFinder-Native

# 1) buat database + tabel + data contoh (sekali saja)
php database/migrate.php

# 2) jalankan server
./serve.sh            # default http://127.0.0.1:8100
./serve.sh 9000       # kalau ingin port lain
```

Buka `http://127.0.0.1:8100` di browser.

**Akun demo**

| Email | Kata sandi |
| --- | --- |
| `nabil@smartfinder.test` | `password123` |
| `ayu@smartfinder.test` | `password123` |
| `bagas@smartfinder.test` | `password123` |

Semua akun contoh (8 mahasiswa) memakai kata sandi `password123`.

### Pengaturan database

Konfigurasi ada di `app/config.php`. Default: host `127.0.0.1`, port `3310`, user `root`,
password kosong, database `smartfinder`. Bisa ditimpa lewat variabel lingkungan:

```bash
DB_HOST=127.0.0.1 DB_PORT=3306 DB_USER=root DB_PASS= DB_NAME=smartfinder php database/migrate.php
```

Bila MySQL Anda di port 3306 (XAMPP/MAMP bawaan), cukup set `DB_PORT=3306` sebelum migrasi **dan**
saat menjalankan server:

```bash
DB_PORT=3306 ./serve.sh
```

### Skema untuk laporan / lampiran UAS

Ekspor database:

```bash
mysqldump -u root -h 127.0.0.1 -P 3310 smartfinder > smartfinder.sql
```

Struktur tabel juga tersedia sebagai berkas terpisah: `database/schema.sql` (bisa diimpor langsung).

---

## 2. Struktur folder

```
SmartFinder-Native/
├── public/                 ← satu-satunya folder yang diakses browser (document root)
│   ├── index.php           front controller: bootstrap, CSRF, dispatch route
│   ├── .htaccess           rewrite untuk Apache
│   └── assets/
│       ├── css/            smartfinder.css (desain asli) + app.css (utility)
│       ├── images/         logo, avatar default
│       └── uploads/        lampiran unggahan (postingan, materi, obrolan)
├── app/                    inti aplikasi (tidak boleh diakses browser)
│   ├── bootstrap.php       autoload, config, database, view
│   ├── config.php          konfigurasi app, database, session
│   ├── Database.php        koneksi PDO + helper query (prepared statement)
│   ├── Router.php          router GET/POST/PATCH/DELETE + nama route
│   ├── Request.php         input, file upload, validasi, redirect
│   ├── Session.php         session, flash message, CSRF, old input
│   ├── Auth.php            login/logout/guard berbasis session
│   ├── View.php            mesin view pengganti Blade
│   ├── Model.php           model dasar + objek Tanggal pengganti Carbon
│   ├── models.php          semua model (Mahasiswa, User, CommunityPost, dst.)
│   ├── helpers.php         e(), route(), asset(), old(), csrf_field(), ...
│   ├── support.php         Str, Koleksi, optional(), foto_profil_url()
│   └── controllers/        Mahasiswa, Komunitas, Chat, Notifikasi, Pengaturan,
│                           Material, Partner, Controller (base)
├── views/                  template PHP (hasil konversi dari Blade)
│   ├── layouts/dashboard.php
│   ├── components/notif-card.php
│   ├── errors/404.php, 403.php, 419.php
│   └── *.php               home, login, daftar, dashboard, komunitas, obrolan, ...
├── database/
│   ├── schema.sql          struktur tabel (MySQL 8 / MariaDB)
│   └── migrate.php         buat database + seed data contoh
├── tools/                  skrip konversi view dari proyek Laravel (sekali pakai)
└── serve.sh                jalankan server pengembangan
```

### Alur satu request

```
browser → public/index.php
        → app/bootstrap.php (autoload, config, PDO, session, folder view)
        → cek CSRF (untuk POST/PATCH/DELETE)
        → routes.php (daftar route)
        → Router::dispatch() → Controller → Model (query PDO) → views/*.php → HTML
```

---

## 3. Daftar fitur

| Fitur | Halaman / route | Keterangan |
| --- | --- | --- |
| Beranda publik | `/` | Pengenalan aplikasi, tombol masuk & daftar |
| Registrasi | `/daftar` | Validasi server: nama, username, email unik, sandi min. 6 |
| Login / logout | `/login`, `/logout` | `password_hash` + `password_verify`, session regenerate |
| Login Google (simulasi) | `/auth/google` | Pilih akun tanpa OAuth; membuat akun jika belum ada |
| Lupa sandi (OTP) | `/lupa-sandi` → `/verifikasi-kode` → `/ganti-sandi` | Kode 6 digit berlaku 15 menit, ditampilkan di halaman (tanpa email server) |
| Lengkapi profil | `/lengkapi-profil` | Program studi, provinsi, kampus, topik minat, foto profil (base64) |
| Dashboard | `/dashboard` | Rekomendasi partner + topik populer dari database |
| Cari partner | `/cari-partner` | Pencarian teks + filter topik, keahlian, jadwal |
| Eksplor topik | `/eksplor-topik` | Daftar materi + unggah/hapus materi |
| Komunitas | `/komunitas` | Feed 5 kategori: diskusi, tanya jawab, materi, grup belajar, acara |
| Detail postingan | `/komunitas/{id}` | Suka, komentar, simpan, gabung study group, ikut event |
| Obrolan pribadi | `/obrolan`, `/obrolan/{id}` | Kirim pesan + lampiran, status online, hapus pesan |
| Obrolan grup | `/obrolan/group/{id}` | Anggota grup belajar, pesan sistem gabung/keluar |
| Notifikasi | `/notifikasi` | Filter semua/belum dibaca/sudah dibaca, tandai dibaca |
| Profil sendiri | `/profil` | Data akademik, bio, statistik aktivitas |
| Profil partner publik | `/partners/{id}` | Lihat profil + kirim undangan belajar |
| Pengaturan | `/pengaturan` | Tab akun, preferensi belajar, privasi, ganti sandi |

---

## 4. Daftar pengguna (aktor)

| Aktor | Hak akses |
| --- | --- |
| Pengunjung (belum login) | Beranda, daftar, login, lupa sandi, login Google |
| Mahasiswa (login) | Semua fitur di atas kecuali halaman admin |
| Pemilik konten | Hapus postingan/komentar/materi/pesan miliknya sendiri |
| Admin grup | Hapus pesan anggota di grup yang ia kelola |

---

## 5. Catatan rekayasa (tanpa framework)

- **Routing**: tabel route di `routes.php`; path dinamis `{param}` diubah menjadi regex.
  Method override (`_method`) dipakai untuk form PATCH/DELETE.
- **Keamanan**: seluruh query memakai *prepared statement* PDO; semua keluaran di-escape
  dengan `e()` (setara `htmlspecialchars`); setiap form membawa token CSRF yang diverifikasi
  di front controller; kata sandi disimpan dengan `password_hash()`.
- **Validasi**: `Request::validate()` mendukung `required`, `email`, `min`, `max`, `unique`,
  `digits`, `confirmed`.
- **View**: `View::capture()` mengeksekusi file PHP dengan `extract()`; layout dipanggil
  dari view halaman melalui `$__sections`. Tidak ada kompilasi template.
- **Model**: kelas kecil di `app/models.php` membungkus hasil query menjadi objek dengan
  relasi sederhana (`$post->user`, `$post->comments`) dan objek `Tanggal` untuk format waktu.
- **Upload**: berkas disimpan di `public/assets/uploads/` dengan nama acak; tipe dibatasi daftar putih.

---

## 6. Perbedaan dengan versi Laravel

| Aspek | Laravel (proyek lama) | Versi native (proyek ini) |
| --- | --- | --- |
| Framework | Laravel 12 | Tidak ada |
| Template | Blade | PHP murni (`views/*.php`) |
| Database | Eloquent ORM | PDO + SQL langsung |
| Migrasi | `php artisan migrate` | `php database/migrate.php` |
| Aset | Vite + Tailwind | CSS hasil build disalin ke `public/assets/css` |
| Login Google | OAuth Socialite | Simulasi pilih akun (tanpa kredensial OAuth) |
| Pengiriman OTP | — | Kode ditampilkan langsung di halaman |

Tampilan, warna, tipografi, tata letak, dan alur halaman dibuat sama dengan versi asli
karena memakai berkas CSS dan markup yang sama.

---

## 7. Pengujian cepat

```bash
# halaman publik
curl -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8100/
curl -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8100/login

# halaman wajib login (tanpa sesi akan diarahkan ke /login, kode 302)
curl -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8100/dashboard
```

Login lewat browser memakai akun demo di atas untuk memeriksa dashboard, komunitas, dan obrolan.
