<?php
/**
 * Halaman 403 (akses ditolak).
 */
$kode = '403';
$title = 'Akses ditolak';
$pesan = $pesan ?? 'Kamu tidak punya izin untuk membuka halaman ini.';
require __DIR__ . '/404.php';
