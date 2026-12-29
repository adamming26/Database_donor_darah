<?php
/**
 * Endpoint POST: Menandai jadwal donasi sebagai selesai atau tidak dilanjutkan.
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

$donasiId = (int) ($_POST['id_donasi'] ?? 0);
$outcome = (string) ($_POST['outcome'] ?? '');

$result = complete_donation($pdo, $donasiId, (int) current_user_id(), $outcome);
if ($result['ok']) {
    $msg = $outcome === 'selesai'
        ? 'Donasi ditandai selesai dan status permintaan diperbarui menjadi Terpenuhi.'
        : 'Status donasi diperbarui menjadi Tidak dilanjutkan.';
    set_flash('success', $msg);
    redirect_to('permintaan-darah.php?id=' . (int) $result['request_id']);
}

set_flash('error', $result['error'] ?? 'Gagal memperbarui status donasi.');
redirect_to('permintaan-darah.php');
