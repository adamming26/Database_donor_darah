<?php
/**
 * Endpoint POST: Pendonor merespons permintaan darah.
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
$pesan = trim((string) ($_POST['pesan'] ?? ''));

$result = submit_donor_response($pdo, $requestId, (int) current_user_id(), $pesan);
if ($result['ok']) {
    set_flash('success', 'Terima kasih! Kesediaan Anda telah dikirim ke pemohon.');
} else {
    set_flash('error', $result['error'] ?? 'Gagal mengirim respons.');
}

redirect_to('permintaan-darah.php' . ($requestId > 0 ? '?id=' . $requestId : ''));
