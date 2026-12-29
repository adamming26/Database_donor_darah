<?php
/**
 * Layanan backend untuk registrasi pendonor, pencarian pendonor, profil, dan edit profil.
 */

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

/**
 * Mendaftarkan pengguna baru sekaligus data pendonor dan riwayat kesehatan dalam satu transaksi.
 */
function register_donor(PDO $pdo, array $input): array
{
    $nama = trim((string) ($input['nama'] ?? ''));
    $email = strtolower(trim((string) ($input['email'] ?? '')));
    $noTelepon = trim((string) ($input['no_telepon'] ?? ''));
    $password = (string) ($input['password'] ?? '');
    $tanggalLahir = trim((string) ($input['tanggal_lahir'] ?? ''));
    $jenisKelamin = (string) ($input['jenis_kelamin'] ?? '');
    $idKecamatan = (int) ($input['id_kecamatan'] ?? 0);
    $alamat = trim((string) ($input['alamat'] ?? ''));
    $idGolonganDarah = (int) ($input['id_golongan_darah'] ?? 0);
    $donorTerakhir = trim((string) ($input['riwayat_donor_terakhir'] ?? ''));
    $memilikiPenyakit = (string) ($input['memiliki_riwayat_penyakit'] ?? '0');
    $keteranganKesehatan = trim((string) ($input['keterangan_kesehatan'] ?? ''));
    $konsumsiObat = trim((string) ($input['konsumsi_obat'] ?? ''));

    $errors = [];

    if ($nama === '' || mb_strlen($nama) < 3) {
        $errors[] = 'Nama lengkap minimal 3 karakter.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    $digitsPhone = preg_replace('/\D+/', '', $noTelepon) ?? '';
    if (strlen($digitsPhone) < 9 || strlen($digitsPhone) > 15) {
        $errors[] = 'Nomor telepon harus terdiri dari 9–15 digit angka.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Kata sandi minimal 6 karakter.';
    }
    if ($tanggalLahir === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalLahir)) {
        $errors[] = 'Tanggal lahir wajib diisi dengan format yang benar.';
    } else {
        $birthDate = DateTimeImmutable::createFromFormat('Y-m-d', $tanggalLahir);
        $today = new DateTimeImmutable('today');
        if (!$birthDate || $birthDate >= $today) {
            $errors[] = 'Tanggal lahir tidak valid.';
        } else {
            $age = $birthDate->diff($today)->y;
            if ($age < 17 || $age > 65) {
                $errors[] = 'Usia pendonor harus antara 17 hingga 65 tahun.';
            }
        }
    }
    if (!in_array($jenisKelamin, ['L', 'P'], true)) {
        $errors[] = 'Pilih jenis kelamin.';
    }
    if ($idKecamatan <= 0) {
        $errors[] = 'Pilih kecamatan tempat tinggal Anda.';
    }
    if ($alamat === '' || mb_strlen($alamat) < 5) {
        $errors[] = 'Alamat lengkap wajib diisi.';
    }
    if ($idGolonganDarah <= 0) {
        $errors[] = 'Pilih golongan darah Anda.';
    }
    if ($donorTerakhir !== '') {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $donorTerakhir)) {
            $errors[] = 'Format tanggal donor terakhir tidak valid.';
        } elseif ($donorTerakhir > date('Y-m-d')) {
            $errors[] = 'Tanggal donor terakhir tidak boleh melebihi hari ini.';
        }
    }
    if (!in_array($memilikiPenyakit, ['0', '1'], true)) {
        $errors[] = 'Pilih status riwayat penyakit.';
    }

    if (!empty($errors)) {
        return ['ok' => false, 'errors' => $errors];
    }

    // Validasi referensi FK kecamatan & golongan_darah
    $stmtKec = $pdo->prepare('SELECT id FROM kecamatan WHERE id = :id LIMIT 1');
    $stmtKec->execute([':id' => $idKecamatan]);
    if (!$stmtKec->fetchColumn()) {
        return ['ok' => false, 'errors' => ['Kecamatan yang dipilih tidak ditemukan.']];
    }

    $stmtGol = $pdo->prepare('SELECT id FROM golongan_darah WHERE id = :id LIMIT 1');
    $stmtGol->execute([':id' => $idGolonganDarah]);
    if (!$stmtGol->fetchColumn()) {
        return ['ok' => false, 'errors' => ['Golongan darah yang dipilih tidak ditemukan.']];
    }

    // Cek duplikasi email
    $stmtEmail = $pdo->prepare('SELECT id FROM pengguna WHERE LOWER(email) = :email LIMIT 1');
    $stmtEmail->execute([':email' => $email]);
    if ($stmtEmail->fetchColumn()) {
        return ['ok' => false, 'errors' => ['Email sudah terdaftar. Silakan masuk atau gunakan email lain.']];
    }

    if ($keteranganKesehatan === '') {
        $keteranganKesehatan = $memilikiPenyakit === '1'
            ? 'Memiliki riwayat penyakit'
            : 'Tidak memiliki riwayat penyakit';
    }
    if ($konsumsiObat === '') {
        $konsumsiObat = 'Tidak';
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        $pdo->beginTransaction();

        $stmtUser = $pdo->prepare('
            INSERT INTO pengguna (
                nama, email, password, no_telepon, jenis_kelamin,
                tanggal_lahir, id_kecamatan, alamat, status_akun
            ) VALUES (
                :nama, :email, :password, :no_telepon, :jenis_kelamin,
                :tanggal_lahir, :id_kecamatan, :alamat, "aktif"
            )
        ');
        $stmtUser->execute([
            ':nama'          => $nama,
            ':email'         => $email,
            ':password'      => $hashedPassword,
            ':no_telepon'    => $digitsPhone,
            ':jenis_kelamin' => $jenisKelamin,
            ':tanggal_lahir' => $tanggalLahir,
            ':id_kecamatan'  => $idKecamatan,
            ':alamat'        => $alamat,
        ]);
        $userId = (int) $pdo->lastInsertId();

        $stmtDonor = $pdo->prepare('
            INSERT INTO pendonor (id_pengguna, id_golongan_darah, stok, tanggal_verifikasi)
            VALUES (:id_pengguna, :id_golongan_darah, "tersedia", NULL)
        ');
        $stmtDonor->execute([
            ':id_pengguna'       => $userId,
            ':id_golongan_darah' => $idGolonganDarah,
        ]);
        $pendonorId = (int) $pdo->lastInsertId();

        $stmtHealth = $pdo->prepare('
            INSERT INTO riwayat_kesehatan (
                id_pendonor, memiliki_riwayat_penyakit, keterangan_kesehatan,
                konsumsi_obat, riwayat_donor_terakhir
            ) VALUES (
                :id_pendonor, :memiliki_penyakit, :keterangan,
                :konsumsi_obat, :donor_terakhir
            )
        ');
        $stmtHealth->execute([
            ':id_pendonor'       => $pendonorId,
            ':memiliki_penyakit' => (int) $memilikiPenyakit,
            ':keterangan'        => encrypt_medical_field($keteranganKesehatan),
            ':konsumsi_obat'     => encrypt_medical_field($konsumsiObat),
            ':donor_terakhir'    => $donorTerakhir !== '' ? $donorTerakhir : null,
        ]);

        $pdo->commit();
        return ['ok' => true, 'user_id' => $userId, 'pendonor_id' => $pendonorId];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Register donor failed: ' . $e->getMessage());
        return ['ok' => false, 'errors' => ['Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.']];
    }
}

/**
 * Pencarian pendonor dengan filter kecamatan, golongan darah, ketersediaan stok, dan pagination.
 */
function search_donors(PDO $pdo, array $filters, int $page = 1, int $perPage = DONORS_PER_PAGE): array
{
    $where = ['u.status_akun = "aktif"', 'p.tanggal_verifikasi IS NOT NULL'];
    $params = [];

    if (!empty($filters['kecamatan'])) {
        $where[] = 'u.id_kecamatan = :kecamatan';
        $params[':kecamatan'] = (int) $filters['kecamatan'];
    }
    if (!empty($filters['golongan'])) {
        $where[] = 'p.id_golongan_darah = :golongan';
        $params[':golongan'] = (int) $filters['golongan'];
    }
    if (!empty($filters['stok']) && in_array($filters['stok'], ['tersedia', 'tidak tersedia'], true)) {
        $where[] = 'p.stok = :stok';
        $params[':stok'] = $filters['stok'];
    }

    $whereSql = implode(' AND ', $where);
    $priorityKec = !empty($filters['kecamatan']) ? (int) $filters['kecamatan'] : 0;

    $countSql = "
        SELECT COUNT(*)
        FROM pendonor p
        JOIN pengguna u ON u.id = p.id_pengguna
        JOIN golongan_darah g ON g.id = p.id_golongan_darah
        JOIN kecamatan k ON k.id = u.id_kecamatan
        WHERE {$whereSql}
    ";
    $stmtCount = $pdo->prepare($countSql);
    $stmtCount->execute($params);
    $total = (int) $stmtCount->fetchColumn();

    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;

    $dataSql = "
        SELECT
            p.id AS id_pendonor,
            p.stok,
            p.tanggal_verifikasi,
            u.id AS id_pengguna,
            u.nama,
            u.no_telepon,
            u.id_kecamatan,
            k.nama_kecamatan,
            g.id AS id_golongan_darah,
            g.nama_golongan,
            g.rhesus
        FROM pendonor p
        JOIN pengguna u ON u.id = p.id_pengguna
        JOIN golongan_darah g ON g.id = p.id_golongan_darah
        JOIN kecamatan k ON k.id = u.id_kecamatan
        WHERE {$whereSql}
        ORDER BY CASE WHEN p.stok = 'tersedia' THEN 0 ELSE 1 END,
                 (u.id_kecamatan = :prio_kec) DESC,
                 p.id ASC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $pdo->prepare($dataSql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->bindValue(':prio_kec', $priorityKec, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
        'items'       => $stmt->fetchAll(),
        'total'       => $total,
        'page'        => $page,
        'per_page'    => $perPage,
        'total_pages' => $totalPages,
    ];
}

/**
 * Mengambil data profil lengkap pendonor yang sedang login beserta riwayat kesehatan,
 * jadwal donasi, notifikasi, riwayat respons, dan permintaan saya.
 */
function get_full_donor_profile(PDO $pdo, int $userId): ?array
{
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
        WHERE u.id = :id
        LIMIT 1
    ');
    $stmt->execute([':id' => $userId]);
    $profile = $stmt->fetch();

    if (!$profile) {
        return null;
    }

    $profile['golongan_darah'] = $profile['nama_golongan']
        ? format_blood_type($profile['nama_golongan'], $profile['rhesus'])
        : '-';

    $health = null;
    $donations = [];
    $responses = [];

    if (!empty($profile['id_pendonor'])) {
        $pendonorId = (int) $profile['id_pendonor'];

        $stmtHealth = $pdo->prepare('
            SELECT id, memiliki_riwayat_penyakit, keterangan_kesehatan,
                   konsumsi_obat, riwayat_donor_terakhir, tanggal_pengisian
            FROM riwayat_kesehatan
            WHERE id_pendonor = :pid
            LIMIT 1
        ');
        $stmtHealth->execute([':pid' => $pendonorId]);
        $health = $stmtHealth->fetch() ?: null;
        if ($health) {
            $health['keterangan_kesehatan'] = decrypt_medical_field($health['keterangan_kesehatan']);
            $health['konsumsi_obat'] = decrypt_medical_field($health['konsumsi_obat']);
        }

        $stmtDonations = $pdo->prepare('
            SELECT
                d.id, d.tanggal_jadwal, d.status_donasi, d.tanggal_selesai,
                f.nama_fasilitas, f.alamat AS alamat_fasilitas,
                r.id_permintaan, r.status_respon,
                pr.nama_pemesan, g.nama_golongan, g.rhesus
            FROM donasi d
            JOIN respon_donor r ON r.id = d.id_respon
            JOIN permintaan_darah pr ON pr.id = r.id_permintaan
            JOIN golongan_darah g ON g.id = pr.id_golongan_darah
            LEFT JOIN fasilitas_kesehatan f ON f.id = d.id_fasilitas
            WHERE r.id_pendonor = :pid
            ORDER BY FIELD(d.status_donasi, "terjadwal", "selesai", "tidak dilanjutkan"), d.tanggal_jadwal ASC
        ');
        $stmtDonations->execute([':pid' => $pendonorId]);
        $donations = $stmtDonations->fetchAll();

        $stmtResponses = $pdo->prepare('
            SELECT
                r.id, r.id_permintaan, r.tanggal_respon, r.status_respon, r.pesan,
                pr.nama_pemesan, pr.jumlah_kantong, pr.tanggal_dibutuhkan, pr.status_permintaan,
                g.nama_golongan, g.rhesus, f.nama_fasilitas, k.nama_kecamatan
            FROM respon_donor r
            JOIN permintaan_darah pr ON pr.id = r.id_permintaan
            JOIN golongan_darah g ON g.id = pr.id_golongan_darah
            JOIN kecamatan k ON k.id = pr.id_kecamatan
            LEFT JOIN fasilitas_kesehatan f ON f.id = pr.id_fasilitas
            WHERE r.id_pendonor = :pid
            ORDER BY r.tanggal_respon DESC, r.id DESC
        ');
        $stmtResponses->execute([':pid' => $pendonorId]);
        $responses = $stmtResponses->fetchAll();
    }

    $stmtMyRequests = $pdo->prepare('
        SELECT
            pr.id, pr.nama_pemesan, pr.jumlah_kantong, pr.tanggal_dibutuhkan,
            pr.status_permintaan, g.nama_golongan, g.rhesus,
            f.nama_fasilitas, k.nama_kecamatan,
            (SELECT COUNT(*) FROM respon_donor r WHERE r.id_permintaan = pr.id) AS total_respon
        FROM permintaan_darah pr
        JOIN golongan_darah g ON g.id = pr.id_golongan_darah
        JOIN kecamatan k ON k.id = pr.id_kecamatan
        LEFT JOIN fasilitas_kesehatan f ON f.id = pr.id_fasilitas
        WHERE pr.id_pengguna = :uid
        ORDER BY pr.tanggal_dibuat DESC, pr.id DESC
    ');
    $stmtMyRequests->execute([':uid' => $userId]);
    $myRequests = $stmtMyRequests->fetchAll();

    return [
        'profile'     => $profile,
        'health'      => $health,
        'donations'   => $donations,
        'responses'   => $responses,
        'my_requests' => $myRequests,
    ];
}

/**
 * Memperbarui profil pendonor (nama & golongan darah terkunci dan tidak dapat diubah).
 */
function update_donor_profile(PDO $pdo, int $userId, array $input): array
{
    $email = strtolower(trim((string) ($input['email'] ?? '')));
    $noTelepon = trim((string) ($input['no_telepon'] ?? ''));
    $idKecamatan = (int) ($input['id_kecamatan'] ?? 0);
    $alamat = trim((string) ($input['alamat'] ?? ''));
    $donorTerakhir = trim((string) ($input['riwayat_donor_terakhir'] ?? ''));
    $keteranganKesehatan = trim((string) ($input['keterangan_kesehatan'] ?? ''));
    $konsumsiObat = trim((string) ($input['konsumsi_obat'] ?? ''));
    $stok = (string) ($input['stok'] ?? 'tersedia');

    $errors = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    $digitsPhone = preg_replace('/\D+/', '', $noTelepon) ?? '';
    if (strlen($digitsPhone) < 9 || strlen($digitsPhone) > 15) {
        $errors[] = 'Nomor telepon harus terdiri dari 9–15 digit angka.';
    }
    if ($idKecamatan <= 0) {
        $errors[] = 'Kecamatan wajib dipilih.';
    }
    if ($alamat === '' || mb_strlen($alamat) < 5) {
        $errors[] = 'Alamat lengkap wajib diisi.';
    }
    if ($donorTerakhir !== '') {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $donorTerakhir)) {
            $errors[] = 'Format tanggal donor terakhir tidak valid.';
        } elseif ($donorTerakhir > date('Y-m-d')) {
            $errors[] = 'Tanggal donor terakhir tidak boleh melebihi hari ini.';
        }
    }
    if (!in_array($stok, ['tersedia', 'tidak tersedia'], true)) {
        $errors[] = 'Status stok darah tidak valid.';
    }

    if (!empty($errors)) {
        return ['ok' => false, 'errors' => $errors];
    }

    // Pastikan email tidak bentrok dengan pengguna lain
    $stmtCheckEmail = $pdo->prepare('SELECT id FROM pengguna WHERE LOWER(email) = :email AND id != :uid LIMIT 1');
    $stmtCheckEmail->execute([':email' => $email, ':uid' => $userId]);
    if ($stmtCheckEmail->fetchColumn()) {
        return ['ok' => false, 'errors' => ['Email tersebut sudah digunakan oleh akun lain.']];
    }

    // Validasi kecamatan
    $stmtKec = $pdo->prepare('SELECT id FROM kecamatan WHERE id = :id LIMIT 1');
    $stmtKec->execute([':id' => $idKecamatan]);
    if (!$stmtKec->fetchColumn()) {
        return ['ok' => false, 'errors' => ['Kecamatan tidak valid.']];
    }

    if ($keteranganKesehatan === '') {
        $keteranganKesehatan = 'Tidak memiliki riwayat penyakit';
    }
    if ($konsumsiObat === '') {
        $konsumsiObat = 'Tidak';
    }

    $lowerKet = mb_strtolower($keteranganKesehatan);
    $hasDisease = (str_contains($lowerKet, 'tidak memiliki') || str_contains($lowerKet, 'tidak ada') || $lowerKet === 'sehat' || $lowerKet === 'normal')
        ? 0
        : 1;

    try {
        $pdo->beginTransaction();

        $stmtUpUser = $pdo->prepare('
            UPDATE pengguna
            SET email = :email, no_telepon = :no_telepon, id_kecamatan = :kecamatan, alamat = :alamat
            WHERE id = :uid
        ');
        $stmtUpUser->execute([
            ':email'      => $email,
            ':no_telepon' => $digitsPhone,
            ':kecamatan'  => $idKecamatan,
            ':alamat'     => $alamat,
            ':uid'        => $userId,
        ]);

        $stmtGetDonor = $pdo->prepare('SELECT id FROM pendonor WHERE id_pengguna = :uid LIMIT 1');
        $stmtGetDonor->execute([':uid' => $userId]);
        $pendonorId = $stmtGetDonor->fetchColumn();

        if ($pendonorId) {
            $stmtUpDonor = $pdo->prepare('UPDATE pendonor SET stok = :stok WHERE id = :pid');
            $stmtUpDonor->execute([
                ':stok' => $stok,
                ':pid'  => (int) $pendonorId,
            ]);

            $encKet = encrypt_medical_field($keteranganKesehatan);
            $encObat = encrypt_medical_field($konsumsiObat);

            $stmtUpsertHealth = $pdo->prepare('
                INSERT INTO riwayat_kesehatan (
                    id_pendonor, memiliki_riwayat_penyakit, keterangan_kesehatan,
                    konsumsi_obat, riwayat_donor_terakhir, tanggal_pengisian
                ) VALUES (
                    :pid, :penyakit, :keterangan, :obat, :donor_terakhir, NOW()
                )
                ON DUPLICATE KEY UPDATE
                    memiliki_riwayat_penyakit = VALUES(memiliki_riwayat_penyakit),
                    keterangan_kesehatan = VALUES(keterangan_kesehatan),
                    konsumsi_obat = VALUES(konsumsi_obat),
                    riwayat_donor_terakhir = VALUES(riwayat_donor_terakhir),
                    tanggal_pengisian = NOW()
            ');
            $stmtUpsertHealth->execute([
                ':pid'            => (int) $pendonorId,
                ':penyakit'       => $hasDisease,
                ':keterangan'     => $encKet,
                ':obat'           => $encObat,
                ':donor_terakhir' => $donorTerakhir !== '' ? $donorTerakhir : null,
            ]);
        }

        $pdo->commit();
        return ['ok' => true];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Update donor profile failed: ' . $e->getMessage());
        return ['ok' => false, 'errors' => ['Gagal menyimpan perubahan profil.']];
    }
}

/**
 * Mengambil daftar pendonor untuk halaman verifikasi petugas.
 */
function list_donors_for_verification(PDO $pdo, string $filter = 'pending'): array
{
    $where = '1=1';
    if ($filter === 'pending') {
        $where = 'p.tanggal_verifikasi IS NULL';
    } elseif ($filter === 'verified') {
        $where = 'p.tanggal_verifikasi IS NOT NULL';
    }

    $sql = "
        SELECT
            p.id AS id_pendonor, p.id_golongan_darah, p.stok, p.tanggal_verifikasi,
            u.id AS id_pengguna, u.nama, u.email, u.no_telepon, u.tanggal_daftar,
            k.nama_kecamatan,
            g.nama_golongan, g.rhesus
        FROM pendonor p
        JOIN pengguna u ON u.id = p.id_pengguna
        JOIN kecamatan k ON k.id = u.id_kecamatan
        JOIN golongan_darah g ON g.id = p.id_golongan_darah
        WHERE {$where}
        ORDER BY (p.tanggal_verifikasi IS NULL) DESC, p.id DESC
    ";
    return $pdo->query($sql)->fetchAll();
}

/**
 * Memverifikasi golongan darah dan tanggal_verifikasi pendonor oleh petugas fasilitas kesehatan.
 */
function verify_donor_by_staff(PDO $pdo, int $pendonorId, ?int $golonganId = null): array
{
    $stmt = $pdo->prepare('SELECT id, id_golongan_darah FROM pendonor WHERE id = :pid LIMIT 1');
    $stmt->execute([':pid' => $pendonorId]);
    $donor = $stmt->fetch();

    if (!$donor) {
        return ['ok' => false, 'error' => 'Data pendonor tidak ditemukan.'];
    }

    $targetGolId = ($golonganId !== null && $golonganId > 0) ? $golonganId : (int) $donor['id_golongan_darah'];
    $stmtGol = $pdo->prepare('SELECT id FROM golongan_darah WHERE id = :gid LIMIT 1');
    $stmtGol->execute([':gid' => $targetGolId]);
    if (!$stmtGol->fetchColumn()) {
        return ['ok' => false, 'error' => 'Golongan darah tidak valid.'];
    }

    $stmtUpd = $pdo->prepare('
        UPDATE pendonor
           SET id_golongan_darah = :gid,
               tanggal_verifikasi = CURDATE()
         WHERE id = :pid
    ');
    $stmtUpd->execute([
        ':gid' => $targetGolId,
        ':pid' => $pendonorId,
    ]);

    return ['ok' => true];
}
