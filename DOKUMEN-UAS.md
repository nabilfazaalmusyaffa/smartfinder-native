# Pemetaan Syarat UAS ke Fitur SmartFinder

Mata kuliah **Pemrograman Web** (2 SKS) — Dosen: Ari Kurniawan, S.Kom., M.T.
D4 Manajemen Informatika 2025, Kelas B, Kelompok 09
Topik: **Aplikasi Smart Finder Mahasiswa**

Repo: <https://github.com/nabilfazaalmusyaffa/smartfinder-native>

---

## 1. Ketentuan teknis (poin 2a) — checklist

| Syarat dari soal | Bukti di repo | Status |
| --- | --- | --- |
| HTML | `views/` (30 view) + `public/index.php` | ✅ |
| CSS | `public/assets/css/smartfinder.css`, `app.css` | ✅ |
| JavaScript | 13 blok `<script>` inline di `views/` | ⚠️ inline, belum ada `*.js` terpisah |
| PHP | 22 berkas: 13 inti `app/*.php` + 8 controller + `routes.php`, `public/index.php` | ✅ |
| Class PHP memakai **Composer** sebagai package manager | `composer.json` (`autoload.classmap` → `app/`), terbukti: `composer dump-autoload -o` → "Generated optimized autoload files containing 38 classes" | ✅ |
| **Dilarang memakai framework PHP** | Tidak ada `vendor/autoload` di kode, tidak ada `Illuminate\`, `Symfony\Component`, `CodeIgniter` | ✅ |
| Export database MySQL (.sql) | `database/smartfinder.sql` (full dump + data) dan `database/schema.sql` (struktur saja) | ✅ |
| Kode program + dokumen diunggah ke GitHub | Repo ini, branch `main` | ✅ |

Jumlah kode: **13.467 baris** (PHP + CSS), **55 route**, **17 tabel** MySQL,
**17 kelas model**, **7 controller**.

---

## 2. Fitur aplikasi

Ada **18 fitur** dalam 4 kelompok. Semua fitur terhubung ke database dan punya alur
input → validasi → simpan → tampil.

### A. Autentikasi & akun (6 fitur)

| # | Fitur | Route | Penjelasan |
| --- | --- | --- | --- |
| 1 | Registrasi | `POST /daftar` | Validasi server: nama wajib, username unik, email unik & format email, sandi min. 6 + konfirmasi |
| 2 | Login / logout | `POST /login`, `POST /logout` | `password_hash()` + `password_verify()`, regenerasi session ID saat login |
| 3 | Login Google (simulasi) | `POST /auth/google` | Pilih akun dari daftar, akun dibuat otomatis jika belum ada. Murni PHP, tanpa OAuth |
| 4 | Lupa sandi (OTP 6 digit) | `POST /lupa-sandi` → `/verifikasi-kode` → `/ganti-sandi` | Kode berlaku 15 menit, ditampilkan di halaman (tanpa mail server) |
| 5 | Lengkapi profil | `POST /lengkapi-profil` | Program studi, provinsi, kampus, topik minat, foto profil (base64) |
| 6 | Ganti sandi | `PATCH /pengaturan/sandi` | Wajib verifikasi sandi lama |

### B. Pencarian & pembelajaran (5 fitur)

| # | Fitur | Route | Penjelasan |
| --- | --- | --- | --- |
| 7 | Dashboard rekomendasi | `GET /dashboard` | Partner cocok berdasarkan irisan topik minat + topik populer dari query agregat |
| 8 | Cari partner | `GET /cari-partner` | Pencarian teks (nama/kampus) + filter topik, keahlian, jadwal belajar |
| 9 | Eksplor topik | `GET /eksplor-topik` | Bank materi per topik, dari tabel `learning_topics` |
| 10 | Unggah materi | `POST /materials`, `DELETE /materials/{id}` | Upload file + judul, tipe dibatasi daftar putih, hanya pemilik yang bisa hapus |
| 11 | Undang belajar | `POST /partners/{id}/invite` | Kirim undangan ke partner, tercatat di `study_invitations` |

### C. Komunitas (3 fitur)

| # | Fitur | Route | Penjelasan |
| --- | --- | --- | --- |
| 12 | Feed komunitas 5 kategori | `GET/POST /komunitas` | Diskusi, tanya jawab, materi, grup belajar, acara — satu tabel berpola kategori |
| 13 | Interaksi postingan | `POST /komunitas/{id}/like`, `/comment`, `/save` | Suka, komentar, simpan; notifikasi otomatis ke pemilik postingan |
| 14 | Gabung grup belajar & acara | `POST /komunitas/{id}/join-study-group`, `/join-event` | Cek kuota, daftar anggota di tabel pivot |

### D. Komunikasi (4 fitur)

| # | Fitur | Route | Penjelasan |
| --- | --- | --- | --- |
| 15 | Obrolan pribadi | `POST /obrolan/{id}/send` | Kirim pesan + lampiran, hapus pesan sendiri, status online via heartbeat |
| 16 | Obrolan grup | `POST /obrolan/group/{id}/send` | Pesan grup, pesan sistem saat gabung/keluar, admin grup bisa hapus pesan anggota |
| 17 | Notifikasi | `GET /notifikasi`, `PATCH /notifikasi/{id}/read` | Filter semua/belum dibaca/sudah dibaca, tandai dibaca satu atau semua |
| 18 | Pengaturan akun & privasi | `PATCH /pengaturan/akun`, `/preferensi`, `/privasi` | Tab akun, preferensi belajar, privasi, ganti sandi |

---

## 3. Daftar pengguna (sesuai poin 3a laporan)

| Aktor | Hak akses |
| --- | --- |
| Pengunjung (belum login) | Beranda, daftar, login, lupa sandi, login Google |
| Mahasiswa (login) | 18 fitur di atas |
| Pemilik konten | Hapus postingan/komentar/materi/pesan miliknya sendiri |
| Admin grup | Hapus pesan anggota di grup yang ia kelola |

Halaman admin terpisah **tidak ada** — hanya route yang dijaga guard login (`302` → `/login`).

---

## 4. Aspek rekayasa yang bisa dijelaskan saat presentasi

1. **Routing** — tabel route di `routes.php`; path dinamis `{param}` dikonversi ke regex oleh
   `Router.php`. Form memakai `_method` untuk PATCH/DELETE.
2. **Keamanan** — seluruh query lewat *prepared statement* PDO; semua output di-escape `e()`
   (`htmlspecialchars`); setiap form membawa token CSRF yang diverifikasi di front controller;
   sandi disimpan `password_hash()`; upload dibatasi daftar putih tipe berkas.
3. **Validasi** — `Request::validate()` mendukung `required`, `email`, `min`, `max`, `unique`,
   `digits`, `confirmed`.
4. **View** — `View::capture()` mengeksekusi file PHP dengan `extract()`, layout via `$__sections`;
   pengganti Blade tanpa kompilasi template.
5. **Model** — kelas kecil di `app/models.php` membungkus hasil PDO menjadi objek dengan relasi
   sederhana (`$post->user`, `$post->comments`) dan objek `Tanggal` pengganti Carbon.
6. **Arsitektur MVC** — `app/controllers/` (7 controller + 1 kelas dasar), `app/models.php` (17 model),
   `views/` (30 template), `public/index.php` sebagai satu-satunya pintu masuk.

---

## 5. Yang masih harus dikerjakan di luar kode

| Syarat soal | Status | Catatan |
| --- | --- | --- |
| Video presentasi di YouTube (poin 1) | ❌ belum | Wajib: close-up wajah + sebut nama tiap anggota, jelaskan analisa → desain → kode → demo fitur |
| Laporan PDF (poin 3) | ✅ sudah | `Downloads/PW_B09_Aplikasi-Smart-Finder.pdf` (26 hlm) | Format `PW_B09_Aplikasi-Smart-Finder.pdf`, A4 portrait, spasi 1.5, Times New Roman 12 |
| Cover laporan berisi hyperlink YouTube + GitHub | ❌ belum | Butuh link video dulu |
| Tabel anggota & pembagian tugas (poin 3b) | ❌ belum | Harus ada di laporan |
| Bagan/grafik analisa (ERD, use case, flowchart) | ⚠️ sebagian | Skema 17 tabel siap jadi dasar ERD |
| Kirim email ke arikurniawan@unesa.ac.id | ❌ belum | Subject: `PW_B09_Aplikasi-Smart-Finder` |