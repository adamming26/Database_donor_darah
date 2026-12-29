<?php
/**
 * Endpoint POST: Pemohon mengonfirmasi respons pendonor dan membuat jadwal donasi.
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

$responId = (int) ($_POST['id_respon'] ?? 0);
$tanggalJadwal = trim((string) ($_POST['tanggal_jadwal'] ?? ''));

$result = confirm_donor_response($pdo, $responId, (int) current_user_id(), $tanggalJadwal !== '' ? $tanggalJadwal : null);
if ($result['ok']) {
    set_flash('success', 'Pendonor berhasil dikonfirmasi dan jadwal donasi telah dibuat.');
    redirect_to('permintaan-darah.php?id=' . (int) $result['request_id']);
}

set_flash('error', $result['error'] ?? 'Gagal mengonfirmasi pendonor.');
redirect_to('permintaan-darah.php');
