<?php
/**
 * Halaman error statis.
 * Dipakai: view('errors.404', [...], 'layouts.blank');
 */
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Terjadi kesalahan') ?></title>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/smartfinder.css') ?>">
    <style>
        body {
            display: grid;
            place-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #e0f2fe, #f8fafc);
            font-family: 'Poppins', system-ui, sans-serif;
        }

        .error-card {
            background: #fff;
            border-radius: 24px;
            padding: 48px 40px;
            max-width: 460px;
            text-align: center;
            box-shadow: 0 24px 60px rgba(15, 23, 42, .12);
        }

        .error-code {
            font-size: 64px;
            font-weight: 800;
            color: var(--blue, #2563EB);
            line-height: 1;
            margin-bottom: 12px;
        }

        .error-card h1 {
            font-size: 22px;
            margin-bottom: 10px;
            color: var(--dark, #0f172a);
        }

        .error-card p {
            color: #64748b;
            font-size: 15px;
            margin-bottom: 24px;
        }

        .error-card a {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 12px;
            background: var(--blue, #2563EB);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="error-card">
        <div class="error-code"><?= e($kode ?? '404') ?></div>
        <h1><?= e($title ?? 'Halaman tidak ditemukan') ?></h1>
        <p><?= e($pesan ?? 'Halaman yang kamu cari tidak tersedia atau sudah dipindahkan.') ?></p>
        <a href="/dashboard">Kembali ke Dashboard</a>
    </div>
</body>

</html>
