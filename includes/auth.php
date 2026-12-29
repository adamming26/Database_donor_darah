<?php
/**
 * Manajemen session, autentikasi pengguna, proteksi CSRF, dan hak akses halaman.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Menghasilkan atau mengembalikan CSRF token aktif dalam session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Tag input hidden CSRF siap pakai di dalam <form>.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Memverifikasi token CSRF pada request POST.
 */
function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Mengecek apakah pengguna sedang login.
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

/**
 * Mengambil ID pengguna yang sedang login, atau null.
 */
function current_user_id(): ?int
{
    return is_logged_in() ? (int) $_SESSION['user_id'] : null;
}

/**
 * Mengambil ringkasan data pengguna login dari database (untuk navbar & otorisasi).
 */
function current_user(PDO $pdo): ?array
{
    static $cachedUser = false;
    if ($cachedUser !== false) {
        return $cachedUser;
    }

    $userId = current_user_id();
    if ($userId === null) {
        $cachedUser = null;
        return null;
    }

    $stmt = $pdo->prepare('
        SELECT
            u.id, u.nama, u.email, u.no_telepon, u.jenis_kelamin, u.tanggal_lahir,
            u.id_kecamatan, u.alamat, u.tanggal_daftar, u.status_akun,
            k.nama_kecamatan,
            p.id AS id_pendonor, p.id_golongan_darah, p.stok, p.tanggal_verifikasi,
            g.nama_golongan, g.rhesus
        FROM pengguna u
        JOIN kecamatan k ON k.id = u.id_kecamatan
        LEFT JOIN pendonor p ON p.id_pengguna = u.id
        LEFT JOIN golongan_darah g ON g.id = p.id_golongan_darah
        WHERE u.id = :id AND u.status_akun = "aktif"
        LIMIT 1
    ');
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch();

    if (!$user) {
        unset($_SESSION['user_id'], $_SESSION['user_nama']);
        $cachedUser = null;
        return null;
    }

    $user['golongan_darah'] = $user['nama_golongan']
        ? format_blood_type($user['nama_golongan'], $user['rhesus'])
        : '-';
    $cachedUser = $user;
    return $user;
}

/**
 * Mewajibkan login untuk mengakses halaman atau aksi tertentu.
 */
function require_login(string $redirectBack = ''): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        $target = 'login.php';
        if ($redirectBack !== '') {
            $target .= '?redirect=' . urlencode($redirectBack);
        }
        redirect_to($target);
    }
}

/**
 * Memverifikasi kredensial login pengguna.
 */
function attempt_login(PDO $pdo, string $email, string $password): array
{
    $email = strtolower(trim($email));
    if ($email === '' || $password === '') {
        return ['ok' => false, 'error' => 'Email dan kata sandi wajib diisi.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Format email tidak valid.'];
    }

    $stmt = $pdo->prepare('
        SELECT id, nama, email, password, status_akun
        FROM pengguna
        WHERE LOWER(email) = :email
        LIMIT 1
    ');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        return ['ok' => false, 'error' => 'Email atau kata sandi salah.'];
    }

    if ($user['status_akun'] !== 'aktif') {
        return ['ok' => false, 'error' => 'Akun Anda berstatus nonaktif.'];
    }

    $storedPassword = (string) $user['password'];
    $info = password_get_info($storedPassword);
    $verified = false;

    if (($info['algo'] ?? 0) !== 0) {
        $verified = password_verify($password, $storedPassword);
        if ($verified && password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $pdo->prepare('UPDATE pengguna SET password = :hash WHERE id = :id');
            $upd->execute([':hash' => $newHash, ':id' => $user['id']]);
        }
    } else {
        // Fallback aman jika database belum dimigrasi: verifikasi lalu langsung upgrade ke password_hash()
        if (hash_equals($storedPassword, $password)) {
            $verified = true;
            try {
                $colLen = (int) $pdo->query("
                    SELECT CHARACTER_MAXIMUM_LENGTH
                    FROM information_schema.COLUMNS
                    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pengguna' AND COLUMN_NAME = 'password'
                ")->fetchColumn();
                if ($colLen < 255) {
                    $pdo->exec('ALTER TABLE `pengguna` MODIFY COLUMN `password` VARCHAR(255) NOT NULL');
                }
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = $pdo->prepare('UPDATE pengguna SET password = :hash WHERE id = :id');
                $upd->execute([':hash' => $newHash, ':id' => $user['id']]);
            } catch (Throwable $e) {
                error_log('Auto-upgrade password hash error: ' . $e->getMessage());
            }
        }
    }

    if (!$verified) {
        return ['ok' => false, 'error' => 'Email atau kata sandi salah.'];
    }

    if (!headers_sent()) {
        session_regenerate_id(true);
    }
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_nama'] = $user['nama'];
    csrf_token();

    return ['ok' => true, 'user' => $user];
}

/**
 * Mengambil notifikasi pengguna login (terbaru di atas) + jumlah belum dibaca.
 */
function fetch_user_notifications(PDO $pdo, int $userId, int $limit = 10): array
{
    $stmtCount = $pdo->prepare('
        SELECT COUNT(*) FROM notifikasi
        WHERE id_pengguna = :uid AND status_baca = "belum dibaca"
    ');
    $stmtCount->execute([':uid' => $userId]);
    $unreadCount = (int) $stmtCount->fetchColumn();

    $stmtList = $pdo->prepare('
        SELECT id, id_permintaan, judul, pesan, status_baca, tanggal_dibuat
        FROM notifikasi
        WHERE id_pengguna = :uid
        ORDER BY tanggal_dibuat DESC, id DESC
        LIMIT :lim
    ');
    $stmtList->bindValue(':uid', $userId, PDO::PARAM_INT);
    $stmtList->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmtList->execute();

    return [
        'unread_count' => $unreadCount,
        'items'        => $stmtList->fetchAll(),
    ];
}
