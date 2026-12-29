<?php
/**
 * Helper umum: sanitasi XSS, format tanggal Indonesia, masking telepon,
 * kompatibilitas golongan darah, dan flash message.
 */

declare(strict_types=1);

/**
 * Escape output HTML untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Format golongan darah lengkap (misal A+).
 */
function format_blood_type(string $namaGolongan, string $rhesus): string
{
    return trim($namaGolongan) . trim($rhesus);
}

/**
 * Inisial nama pengguna (maksimal 2 huruf) untuk avatar navbar.
 */
function user_initials(string $nama): string
{
    $parts = preg_split('/\s+/', trim($nama)) ?: [];
    $initials = '';
    foreach ($parts as $part) {
        if ($part !== '') {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
            if (mb_strlen($initials) >= 2) {
                break;
            }
        }
    }
    return $initials !== '' ? $initials : 'DD';
}

/**
 * Format nomor telepon menjadi mudah dibaca (0812 3456 7801 atau 0401 312 346).
 */
function format_phone(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? $phone;
    if (strlen($digits) === 12) {
        return substr($digits, 0, 4) . ' ' . substr($digits, 4, 4) . ' ' . substr($digits, 8);
    }
    if (strlen($digits) === 11) {
        return substr($digits, 0, 4) . ' ' . substr($digits, 4, 4) . ' ' . substr($digits, 8);
    }
    if (strlen($digits) === 10) {
        return substr($digits, 0, 4) . ' ' . substr($digits, 4, 3) . ' ' . substr($digits, 7);
    }
    return $phone;
}

/**
 * Menyamarkan nomor telepon untuk pengunjung yang belum login.
 */
function mask_phone(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? $phone;
    if (strlen($digits) <= 4) {
        return str_repeat('•', strlen($digits));
    }
    $prefix = substr($digits, 0, 8);
    $formattedPrefix = strlen($prefix) > 4
        ? substr($prefix, 0, 4) . ' ' . substr($prefix, 4)
        : $prefix;
    return $formattedPrefix . ' ••••';
}

/**
 * Nama bulan dalam Bahasa Indonesia.
 */
function indo_month_name(int $month, bool $short = false): string
{
    $full = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $abbr = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    return $short ? ($abbr[$month] ?? '') : ($full[$month] ?? '');
}

/**
 * Format tanggal ke Bahasa Indonesia (contoh: 5 Des 2026 atau 5 Desember 2026).
 */
function format_tanggal_id(?string $dateStr, bool $shortMonth = false, bool $withTime = false): string
{
    if ($dateStr === null || trim($dateStr) === '') {
        return '-';
    }
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return $dateStr;
    }
    $day = (int) date('j', $ts);
    $month = (int) date('n', $ts);
    $year = date('Y', $ts);
    $formatted = $day . ' ' . indo_month_name($month, $shortMonth) . ' ' . $year;

    if ($withTime) {
        $time = date('H.i', $ts);
        if ($time !== '00.00') {
            $formatted .= ' · ' . $time;
        }
    }
    return $formatted;
}

/**
 * Daftar kecocokan golongan darah: sistem ini mewajibkan golongan darah yang sama persis.
 */
function blood_compatibility_map(): array
{
    return [
        'A+'  => ['A+'],
        'A-'  => ['A-'],
        'B+'  => ['B+'],
        'B-'  => ['B-'],
        'AB+' => ['AB+'],
        'AB-' => ['AB-'],
        'O+'  => ['O+'],
        'O-'  => ['O-'],
    ];
}

/**
 * Mengembalikan teks label status permintaan beserta class badge CSS (pembeda berbasis bentuk, bukan warna acak).
 */
function request_status_meta(string $status): array
{
    return match ($status) {
        'menunggu pendonor'  => ['label' => 'Menunggu pendonor',  'class' => 'badge-shape-hollow', 'shape' => 'hollow'],
        'pendonor ditemukan' => ['label' => 'Pendonor ditemukan', 'class' => 'badge-shape-dot',    'shape' => 'dot'],
        'terpenuhi'          => ['label' => 'Terpenuhi',          'class' => 'badge-shape-solid',  'shape' => 'solid'],
        'dibatalkan'         => ['label' => 'Dibatalkan',         'class' => 'badge-shape-muted',  'shape' => 'hollow'],
        'kadaluwarsa'        => ['label' => 'Kadaluwarsa',        'class' => 'badge-shape-muted',  'shape' => 'hollow'],
        default              => ['label' => ucfirst($status),     'class' => 'badge-shape-muted',  'shape' => 'hollow'],
    };
}

/**
 * Mengembalikan teks label status donasi beserta class badge CSS (pembeda berbasis bentuk).
 */
function donation_status_meta(string $status): array
{
    return match ($status) {
        'terjadwal'         => ['label' => 'Terjadwal',         'class' => 'badge-shape-dot',   'shape' => 'dot'],
        'selesai'           => ['label' => 'Selesai',           'class' => 'badge-shape-solid', 'shape' => 'solid'],
        'tidak dilanjutkan' => ['label' => 'Tidak dilanjutkan', 'class' => 'badge-shape-muted', 'shape' => 'hollow'],
        default             => ['label' => ucfirst($status),    'class' => 'badge-shape-muted', 'shape' => 'hollow'],
    };
}

/**
 * Menghitung status jeda donor (minimal 60 hari sejak donor terakhir).
 */
function donor_interval_status(?string $lastDonationDate): array
{
    if ($lastDonationDate === null || trim($lastDonationDate) === '') {
        return [
            'eligible'       => true,
            'days_since'     => null,
            'days_remaining' => 0,
            'message'        => 'Anda belum memiliki riwayat donor sebelumnya dan siap mendonorkan darah.',
        ];
    }

    $last = new DateTimeImmutable($lastDonationDate);
    $today = new DateTimeImmutable('today');
    $diff = $last->diff($today);
    $daysSince = $diff->invert ? 0 : (int) $diff->days;
    $remaining = max(0, DONATION_INTERVAL_DAYS - $daysSince);

    if ($daysSince >= DONATION_INTERVAL_DAYS) {
        return [
            'eligible'       => true,
            'days_since'     => $daysSince,
            'days_remaining' => 0,
            'message'        => 'Jeda donor terpenuhi. Anda sudah dapat mendonorkan darah kembali.',
        ];
    }

    return [
        'eligible'       => false,
        'days_since'     => $daysSince,
        'days_remaining' => $remaining,
        'message'        => "Jeda donor minimal 2 bulan. Anda dapat mendonorkan darah kembali dalam {$remaining} hari lagi.",
    ];
}

/**
 * Menyimpan pesan flash di session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Mengambil dan menghapus pesan flash dari session.
 */
function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Redirect aman ke halaman dalam aplikasi.
 */
function redirect_to(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Mengambil daftar semua kecamatan (11 kecamatan Kota Kendari).
 */
function fetch_kecamatan(PDO $pdo): array
{
    return $pdo->query('SELECT id, nama_kecamatan FROM kecamatan ORDER BY id ASC')->fetchAll();
}

/**
 * Mengambil daftar 8 golongan darah beserta label lengkapnya.
 */
function fetch_golongan_darah(PDO $pdo): array
{
    $rows = $pdo->query('SELECT id, nama_golongan, rhesus FROM golongan_darah ORDER BY id ASC')->fetchAll();
    foreach ($rows as &$row) {
        $row['label'] = format_blood_type($row['nama_golongan'], $row['rhesus']);
    }
    return $rows;
}

/**
 * Mengambil fasilitas kesehatan resmi (Rumah Sakit & Puskesmas di Kota Kendari).
 */
function fetch_fasilitas_kesehatan(PDO $pdo, bool $onlyRsAndPuskesmas = true): array
{
    $sql = '
        SELECT f.id, f.nama_fasilitas, f.alamat, f.id_kecamatan, f.no_telepon, k.nama_kecamatan
        FROM fasilitas_kesehatan f
        JOIN kecamatan k ON k.id = f.id_kecamatan
    ';
    if ($onlyRsAndPuskesmas) {
        $sql .= " WHERE (f.nama_fasilitas LIKE 'RS%' OR f.nama_fasilitas LIKE 'Puskesmas%')";
    }
    $sql .= ' ORDER BY CASE WHEN f.nama_fasilitas LIKE "RS%" THEN 0 ELSE 1 END, f.nama_fasilitas ASC';

    return $pdo->query($sql)->fetchAll();
}

/**
 * Mengambil pesan penolakan dari trigger SQLSTATE 45000 (SIGNAL).
 */
function extract_trigger_error(PDOException $e): ?string
{
    $sqlState = (string) ($e->errorInfo[0] ?? $e->getCode());
    if ($sqlState === '45000') {
        return (string) ($e->errorInfo[2] ?? 'Operasi ditolak oleh aturan basis data.');
    }
    return null;
}

/**
 * Mengambil kunci simetris 32-byte untuk sodium_crypto_secretbox dari luar basis data.
 */
function get_encryption_key(): string
{
    static $cachedKey = null;
    if ($cachedKey !== null) {
        return $cachedKey;
    }

    $envKey = getenv('DONOR_ENC_KEY');
    if (is_string($envKey) && trim($envKey) !== '') {
        $raw = base64_decode(trim($envKey), true);
        if ($raw !== false && strlen($raw) === SODIUM_CRYPTO_SECRETBOX_KEYBYTES) {
            $cachedKey = $raw;
            return $cachedKey;
        }
    }

    $keyFile = defined('ENCRYPTION_KEY_PATH') ? ENCRYPTION_KEY_PATH : (__DIR__ . '/../config/encryption.key');
    if (is_file($keyFile)) {
        $raw = base64_decode(trim((string) file_get_contents($keyFile)), true);
        if ($raw !== false && strlen($raw) === SODIUM_CRYPTO_SECRETBOX_KEYBYTES) {
            $cachedKey = $raw;
            return $cachedKey;
        }
    }

    $newKey = random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES);
    @file_put_contents($keyFile, base64_encode($newKey), LOCK_EX);
    $cachedKey = $newKey;
    return $cachedKey;
}

/**
 * Mengenkripsi teks catatan medis menggunakan sodium_crypto_secretbox.
 */
function encrypt_medical_field(string $plaintext): string
{
    if (str_starts_with($plaintext, 'enc:v1:')) {
        return $plaintext;
    }
    $key = get_encryption_key();
    $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    $cipher = sodium_crypto_secretbox($plaintext, $nonce, $key);
    return 'enc:v1:' . base64_encode($nonce . $cipher);
}

/**
 * Mendekripsi teks catatan medis yang dienkripsi dengan encrypt_medical_field().
 */
function decrypt_medical_field(?string $stored): string
{
    if ($stored === null || $stored === '') {
        return '';
    }
    if (!str_starts_with($stored, 'enc:v1:')) {
        return $stored;
    }

    $payload = base64_decode(substr($stored, 7), true);
    if ($payload === false || strlen($payload) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) {
        return '[Data medis terenkripsi tidak dapat dibaca]';
    }

    $nonce = substr($payload, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    $cipher = substr($payload, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    $plain = sodium_crypto_secretbox_open($cipher, $nonce, get_encryption_key());
    return $plain === false ? '[Data medis terenkripsi tidak dapat dibaca]' : $plain;
}
