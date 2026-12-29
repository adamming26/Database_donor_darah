<?php
/**
 * Endpoint POST: Mengubah status ketersediaan stok darah pendonor yang sedang login.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$pdo = getDB();
require_login('profil.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'Permintaan tidak valid.');
    redirect_to('profil.php');
}

$stok = (string) ($_POST['stok'] ?? '');
if (!in_array($stok, ['tersedia', 'tidak tersedia'], true)) {
    set_flash('error', 'Status stok darah tidak valid.');
    redirect_to('profil.php');
}

$userId = (int) current_user_id();
$stmt = $pdo->prepare('UPDATE pendonor SET stok = :stok WHERE id_pengguna = :uid');
$stmt->execute([
    ':stok' => $stok,
    ':uid'  => $userId,
]);

set_flash('success', 'Status stok darah Anda diperbarui menjadi "' . ucfirst($stok) . '".');
redirect_to('profil.php');
