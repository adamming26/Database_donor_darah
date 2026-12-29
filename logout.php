<?php
/**
 * Proses logout aman dan penghapusan session.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf()) {
    set_flash('error', 'Permintaan keluar tidak valid.');
    redirect_to('index.php');
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        (bool) $params['secure'],
        (bool) $params['httponly']
    );
}
session_destroy();

session_start();
set_flash('success', 'Anda telah keluar dari akun.');
redirect_to('login.php');
