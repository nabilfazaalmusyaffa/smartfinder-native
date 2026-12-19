<?php
/**
 * Inisialisasi aplikasi: autoload, config, database, session, view.
 * Dipakai oleh public/index.php (web) dan app/console.php (CLI).
 */

declare(strict_types=1);

$baseDir = dirname(__DIR__);

spl_autoload_register(function (string $class) use ($baseDir) {
    foreach (['/app/', '/app/controllers/'] as $folder) {
        $file = $baseDir . $folder . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once $baseDir . '/app/helpers.php';
require_once $baseDir . '/app/support.php';
require_once $baseDir . '/app/Model.php';
require_once $baseDir . '/app/models.php';

$config = require $baseDir . '/app/config.php';
AppConfig::load($baseDir);

Database::boot($config['database']);
View::setDirectory($baseDir . '/views');

return $config;
