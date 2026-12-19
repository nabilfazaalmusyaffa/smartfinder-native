-- =============================================================================
-- SmartFinder — Skema Database (MySQL 8 / MariaDB)
-- PHP Native, tanpa framework. Import lewat: mysql -u root smartfinder < schema.sql
-- atau jalankan `php database/migrate.php` untuk membuat ulang dari nol + data contoh.
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ── Akun inti ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name              VARCHAR(255) NOT NULL,
    email             VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password          VARCHAR(255) NOT NULL,
    google_id         VARCHAR(255) NULL,
    avatar            VARCHAR(255) NULL,
    provider          VARCHAR(50) NULL,
    is_online         TINYINT(1) NOT NULL DEFAULT 0,
    last_seen         TIMESTAMP NULL,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Profil mahasiswa (tabel utama aplikasi) ──────────────────────────────────
CREATE TABLE IF NOT EXISTS mahasiswa (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id               BIGINT UNSIGNED NULL,
    nama                  VARCHAR(255) NOT NULL,
    username              VARCHAR(100) NULL UNIQUE,
    email                 VARCHAR(255) NOT NULL UNIQUE,
    password              VARCHAR(255) NOT NULL,
    phone                 VARCHAR(20) NULL,
    jurusan               VARCHAR(255) NULL,
    skill                 TEXT NULL,
    minat_belajar         VARCHAR(255) NULL,
    jadwal_kosong         VARCHAR(255) NULL,
    program_studi         VARCHAR(255) NULL,
    universitas           VARCHAR(255) NULL,
    provinsi              VARCHAR(255) NULL,
    foto_profil           LONGTEXT NULL,
    topik_minat           VARCHAR(255) NULL,
    keahlian_custom       TEXT NULL,
    profile_completed     TINYINT(1) NOT NULL DEFAULT 0,
    reset_code            VARCHAR(6) NULL,
    reset_code_expires_at TIMESTAMP NULL,
    angkatan              VARCHAR(50) NULL,
    bio                   TEXT NULL,
    portfolio_link        VARCHAR(255) NULL,
    is_profile_public     TINYINT(1) NOT NULL DEFAULT 1,
    is_online_visible     TINYINT(1) NOT NULL DEFAULT 1,
    message_permission    VARCHAR(50) NOT NULL DEFAULT 'Semua orang',
    tingkat_kemampuan     VARCHAR(255) NULL,
    waktu_belajar         TEXT NULL,
    github_link           VARCHAR(255) NULL,
    linkedin_link         VARCHAR(255) NULL,
    instagram_link        VARCHAR(255) NULL,
    is_online             TINYINT(1) NOT NULL DEFAULT 0,
    last_seen             TIMESTAMP NULL,
    created_at            TIMESTAMP NULL,
    updated_at            TIMESTAMP NULL,
    CONSTRAINT fk_mahasiswa_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Notifikasi ───────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS notifications (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    BIGINT UNSIGNED NOT NULL,
    sender_id  BIGINT UNSIGNED NULL,
    type       VARCHAR(255) NOT NULL,
    title      VARCHAR(255) NOT NULL,
    message    TEXT NOT NULL,
    target_url VARCHAR(255) NULL,
    is_read    TINYINT(1) NOT NULL DEFAULT 0,
    read_at    TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_notif_sender FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Obrolan pribadi ──────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS conversations (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_one_id     BIGINT UNSIGNED NOT NULL,
    user_two_id     BIGINT UNSIGNED NOT NULL,
    last_message_at TIMESTAMP NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    CONSTRAINT fk_conv_one FOREIGN KEY (user_one_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_conv_two FOREIGN KEY (user_two_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    conversation_id BIGINT UNSIGNED NOT NULL,
    sender_id       BIGINT UNSIGNED NOT NULL,
    receiver_id     BIGINT UNSIGNED NOT NULL,
    message         TEXT NOT NULL,
    attachment      VARCHAR(255) NULL,
    is_read         TINYINT(1) NOT NULL DEFAULT 0,
    read_at         TIMESTAMP NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    CONSTRAINT fk_msg_conv FOREIGN KEY (conversation_id) REFERENCES conversations (id) ON DELETE CASCADE,
    CONSTRAINT fk_msg_sender FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_msg_receiver FOREIGN KEY (receiver_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Undangan belajar ─────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS study_invitations (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_id       BIGINT UNSIGNED NOT NULL,
    receiver_id     BIGINT UNSIGNED NOT NULL,
    conversation_id BIGINT UNSIGNED NULL,
    topic           VARCHAR(255) NULL,
    message         TEXT NULL,
    status          ENUM('pending','accepted','rejected','cancelled') NOT NULL DEFAULT 'pending',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    CONSTRAINT fk_inv_sender FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_inv_receiver FOREIGN KEY (receiver_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_inv_conv FOREIGN KEY (conversation_id) REFERENCES conversations (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Komunitas (diskusi, tanya jawab, materi, grup belajar, acara) ────────────
CREATE TABLE IF NOT EXISTS community_posts (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id        BIGINT UNSIGNED NOT NULL,
    category       VARCHAR(255) NOT NULL,
    topic          VARCHAR(255) NULL,
    title          VARCHAR(255) NOT NULL,
    body           TEXT NOT NULL,
    attachment     VARCHAR(255) NULL,
    event_date     DATETIME NULL,
    group_schedule VARCHAR(255) NULL,
    created_at     TIMESTAMP NULL,
    updated_at     TIMESTAMP NULL,
    CONSTRAINT fk_post_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS community_post_likes (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id    BIGINT UNSIGNED NOT NULL,
    user_id    BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY uniq_like (post_id, user_id),
    CONSTRAINT fk_like_post FOREIGN KEY (post_id) REFERENCES community_posts (id) ON DELETE CASCADE,
    CONSTRAINT fk_like_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS community_post_comments (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id    BIGINT UNSIGNED NOT NULL,
    user_id    BIGINT UNSIGNED NOT NULL,
    comment    TEXT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_comment_post FOREIGN KEY (post_id) REFERENCES community_posts (id) ON DELETE CASCADE,
    CONSTRAINT fk_comment_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS saved_posts (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id    BIGINT UNSIGNED NOT NULL,
    user_id    BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY uniq_saved (post_id, user_id),
    CONSTRAINT fk_saved_post FOREIGN KEY (post_id) REFERENCES community_posts (id) ON DELETE CASCADE,
    CONSTRAINT fk_saved_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS study_group_members (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id    BIGINT UNSIGNED NOT NULL,
    user_id    BIGINT UNSIGNED NOT NULL,
    status     VARCHAR(255) NOT NULL DEFAULT 'joined',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY uniq_member (post_id, user_id),
    CONSTRAINT fk_member_post FOREIGN KEY (post_id) REFERENCES community_posts (id) ON DELETE CASCADE,
    CONSTRAINT fk_member_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS event_participants (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id    BIGINT UNSIGNED NOT NULL,
    user_id    BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY uniq_event (post_id, user_id),
    CONSTRAINT fk_ev_post FOREIGN KEY (post_id) REFERENCES community_posts (id) ON DELETE CASCADE,
    CONSTRAINT fk_ev_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Materi belajar ───────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS materials (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NOT NULL,
    title       VARCHAR(255) NOT NULL,
    topic       VARCHAR(255) NULL,
    type        VARCHAR(255) NOT NULL DEFAULT 'pdf',
    description TEXT NULL,
    file_path   VARCHAR(255) NULL,
    file_name   VARCHAR(255) NULL,
    url         VARCHAR(255) NULL,
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,
    CONSTRAINT fk_material_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Grup obrolan ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS group_conversations (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    study_group_post_id BIGINT UNSIGNED NULL,
    name                VARCHAR(255) NOT NULL,
    description         TEXT NULL,
    created_by          BIGINT UNSIGNED NOT NULL,
    last_message_at     TIMESTAMP NULL,
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,
    CONSTRAINT fk_group_post FOREIGN KEY (study_group_post_id) REFERENCES community_posts (id) ON DELETE SET NULL,
    CONSTRAINT fk_group_creator FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS group_conversation_members (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    group_conversation_id BIGINT UNSIGNED NOT NULL,
    user_id               BIGINT UNSIGNED NOT NULL,
    role                  VARCHAR(255) NOT NULL DEFAULT 'member',
    joined_at             TIMESTAMP NULL,
    created_at            TIMESTAMP NULL,
    updated_at            TIMESTAMP NULL,
    UNIQUE KEY uniq_group_member (group_conversation_id, user_id),
    CONSTRAINT fk_gm_group FOREIGN KEY (group_conversation_id) REFERENCES group_conversations (id) ON DELETE CASCADE,
    CONSTRAINT fk_gm_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS group_messages (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    group_conversation_id BIGINT UNSIGNED NOT NULL,
    sender_id             BIGINT UNSIGNED NULL,
    type                  VARCHAR(255) NOT NULL DEFAULT 'text',
    message               TEXT NULL,
    attachment            VARCHAR(255) NULL,
    created_at            TIMESTAMP NULL,
    updated_at            TIMESTAMP NULL,
    CONSTRAINT fk_grpmsg_group FOREIGN KEY (group_conversation_id) REFERENCES group_conversations (id) ON DELETE CASCADE,
    CONSTRAINT fk_grpmsg_sender FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Bank materi umum (dipakai halaman eksplor topik) ─────────────────────────
CREATE TABLE IF NOT EXISTS learning_topics (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(255) NOT NULL,
    icon       VARCHAR(50) NOT NULL DEFAULT 'book',
    color      VARCHAR(20) NOT NULL DEFAULT '#7c3aed',
    bg         VARCHAR(20) NOT NULL DEFAULT '#ede9fe',
    member     INT NOT NULL DEFAULT 0,
    materi     INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
