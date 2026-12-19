<?php
/**
 * Front controller: satu-satunya pintu masuk aplikasi.
 * Dokument root harus diarahkan ke folder public/ (lihat README).
 */

declare(strict_types=1);

$config = require dirname(__DIR__) . '/app/bootstrap.php';

error_reporting(E_ALL);
ini_set('display_errors', $config['app']['debug'] ? '1' : '0');

// ── Berkas statis dilayani apa adanya saat memakai server bawaan PHP ─────────
$uri = Request::uri();
$assetPath = dirname(__DIR__) . '/public' . $uri;
if ($uri !== '/' && is_file($assetPath)) {
    return false;
}

Session::start($config['session']);

// ── CSRF untuk semua request pengubah data ───────────────────────────────────
if (in_array(Request::method(), ['POST', 'PATCH', 'PUT', 'DELETE'], true)) {
    if (!Session::verifyCsrf($_POST['_token'] ?? null)) {
        http_response_code(419);
        view('errors.419');
        exit;
    }
}

require dirname(__DIR__) . '/routes.php';

Router::dispatch(Request::method(), $uri);
