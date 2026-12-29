<?php
/**
 * Endpoint POST: Verifikasi golongan darah dan tanggal_verifikasi pendonor oleh petugas.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/donor_service.php';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'Permintaan tidak valid.');
    redirect_to('verifikasi-petugas.php');
}

if (empty($_SESSION['staff_verified'])) {
    set_flash('error', 'Sesi petugas belum aktif.');
    redirect_to('verifikasi-petugas.php');
}

$pendonorId = (int) ($_POST['id_pendonor'] ?? 0);
$golonganId = isset($_POST['id_golongan_darah']) ? (int) $_POST['id_golongan_darah'] : null;

$res = verify_donor_by_staff($pdo, $pendonorId, $golonganId);
if ($res['ok']) {
    set_flash('success', 'Pendonor berhasil diverifikasi dan tercatat di direktori terverifikasi.');
} else {
    set_flash('error', $res['error'] ?? 'Gagal memverifikasi pendonor.');
}

redirect_to('verifikasi-petugas.php');
