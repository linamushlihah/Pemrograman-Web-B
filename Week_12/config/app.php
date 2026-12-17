<?php
declare(strict_types=1);

if (!defined('BASE_URL')) {
    define('BASE_URL', '/' . basename(dirname(__DIR__)));
}

define('APP_NAME', 'PPDB Online SMK Nusantara');

// Batas waktu tidak aktif sebelum sesi pengguna berakhir (30 menit).
define('SESSION_IDLE_TIMEOUT', 1800);
