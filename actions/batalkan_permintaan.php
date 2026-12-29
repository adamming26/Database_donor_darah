<?php
/**
 * Endpoint POST: Pemohon membatalkan permintaan darah.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/request_service.php';

$pdo = getDB();
require_login('permintaan-darah.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'Permintaan tidak valid.');
    redirect_to('permintaan-darah.php');
}

$requestId = (int) ($_POST['id_permintaan'] ?? 0);
$result = cancel_blood_request($pdo, $requestId, (int) current_user_id());

if ($result['ok']) {
    set_flash('success', 'Permintaan darah berhasil dibatalkan.');
} else {
    set_flash('error', $result['error'] ?? 'Gagal membatalkan permintaan.');
}

redirect_to('permintaan-darah.php' . ($requestId > 0 ? '?id=' . $requestId : ''));
