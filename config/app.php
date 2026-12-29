<?php
/**
 * Konfigurasi umum aplikasi Donor Darah Kendari.
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Makassar'); // WITA (Kota Kendari)

define('APP_NAME', 'Donor Darah Kendari');
define('APP_SUBTITLE', 'Kota Kendari, Sulawesi Tenggara');
define('APP_YEAR', '2026');
define('DONATION_INTERVAL_DAYS', 60); // Jeda donor minimal 2 bulan (~60 hari)
define('DONORS_PER_PAGE', 8);
define('REQUESTS_PER_PAGE', 10);
define('ENCRYPTION_KEY_PATH', __DIR__ . '/encryption.key');
define('STAFF_VERIFICATION_PIN', getenv('STAFF_VERIFICATION_PIN') ?: 'PMI-KDI-2026');

/**
 * Menghasilkan path relatif/URL yang aman dari root project.
 */
function app_base_path(): string
{
    static $basePath = null;
    if ($basePath !== null) {
        return $basePath;
    }

    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..') ?: '');
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');

    if ($docRoot !== '' && $projectRoot !== '' && str_starts_with(strtolower($projectRoot), strtolower($docRoot))) {
        $rel = substr($projectRoot, strlen($docRoot));
        $basePath = '/' . trim($rel, '/');
        if ($basePath === '/') {
            $basePath = '';
        }
    } else {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $dir = dirname($scriptName);
        if (str_ends_with($dir, '/actions') || str_ends_with($dir, '/database')) {
            $dir = dirname($dir);
        }
        $basePath = ($dir === '/' || $dir === '\\' || $dir === '.') ? '' : rtrim($dir, '/');
    }

    return $basePath;
}

/**
 * Menghasilkan URL lengkap relatif terhadap root aplikasi.
 */
function url(string $path = ''): string
{
    $base = app_base_path();
    $clean = ltrim($path, '/');
    if ($clean === '') {
        return $base === '' ? 'index.php' : $base . '/';
    }
    return ($base === '' ? '' : $base) . '/' . $clean;
}
