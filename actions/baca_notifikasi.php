<?php
/**
 * Endpoint POST: Menandai satu atau semua notifikasi sebagai sudah dibaca.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$pdo = getDB();
require_login('profil.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'Permintaan tidak valid.');
    redirect_to('profil.php');
}

$userId = (int) current_user_id();
$markAll = !empty($_POST['all']);
$notifId = (int) ($_POST['id_notifikasi'] ?? 0);

if ($markAll) {
    $stmt = $pdo->prepare("UPDATE notifikasi SET status_baca = 'sudah dibaca' WHERE id_pengguna = :uid AND status_baca = 'belum dibaca'");
    $stmt->execute([':uid' => $userId]);
    set_flash('success', 'Semua notifikasi ditandai sudah dibaca.');
} elseif ($notifId > 0) {
    $stmt = $pdo->prepare("UPDATE notifikasi SET status_baca = 'sudah dibaca' WHERE id = :id AND id_pengguna = :uid");
    $stmt->execute([':id' => $notifId, ':uid' => $userId]);
}

$redirect = trim((string) ($_POST['redirect'] ?? ''));
if ($redirect !== '' && !str_contains($redirect, '://') && !str_starts_with($redirect, '//')) {
    header('Location: ' . $redirect);
    exit;
}
redirect_to('profil.php#notifikasi');
