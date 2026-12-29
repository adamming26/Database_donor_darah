<?php
/**
 * Layanan backend untuk permintaan darah, pencocokan pendonor, notifikasi,
 * respons pendonor, konfirmasi jadwal donasi, penyelesaian donasi, dan riwayat status.
 */

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

/**
 * Memperbarui permintaan yang sudah melewati tanggal_dibutuhkan menjadi 'kadaluwarsa'.
 */
function sync_expired_requests(PDO $pdo): void
{
    $stmt = $pdo->query("
        SELECT id, id_pengguna, status_permintaan
        FROM permintaan_darah
        WHERE status_permintaan IN ('menunggu pendonor', 'pendonor ditemukan')
          AND tanggal_dibutuhkan < NOW()
    ");
    $expiredRows = $stmt->fetchAll();

    if (empty($expiredRows)) {
        return;
    }

    try {
        $pdo->beginTransaction();
        $updReq = $pdo->prepare("UPDATE permintaan_darah SET status_permintaan = 'kadaluwarsa' WHERE id = :id");
        $insHist = $pdo->prepare("
            INSERT INTO riwayat_status_permintaan (id_permintaan, id_pengguna, status_sebelumnya, status_baru, keterangan)
            VALUES (:pid, :uid, :prev, 'kadaluwarsa', 'Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.')
        ");

        foreach ($expiredRows as $row) {
            $updReq->execute([':id' => $row['id']]);
            $insHist->execute([
                ':pid'  => $row['id'],
                ':uid'  => $row['id_pengguna'],
                ':prev' => $row['status_permintaan'],
            ]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Sync expired requests error: ' . $e->getMessage());
    }
}

/**
 * Statistik dinamis untuk halaman Beranda.
 */
function get_home_stats(PDO $pdo): array
{
    return [
        'total_pendonor'      => (int) $pdo->query('SELECT COUNT(*) FROM pendonor')->fetchColumn(),
        'permintaan_menunggu' => (int) $pdo->query("SELECT COUNT(*) FROM permintaan_darah WHERE status_permintaan = 'menunggu pendonor'")->fetchColumn(),
        'total_kecamatan'     => (int) $pdo->query('SELECT COUNT(*) FROM kecamatan')->fetchColumn(),
        'total_fasilitas'     => (int) $pdo->query('SELECT COUNT(*) FROM fasilitas_kesehatan')->fetchColumn(),
    ];
}

/**
 * Mengambil daftar permintaan yang masih menunggu pendonor untuk Beranda.
 */
function get_waiting_requests(PDO $pdo, int $limit = 3): array
{
    $stmt = $pdo->prepare("
        SELECT
            pr.id, pr.nama_pemesan, pr.jumlah_kantong, pr.tanggal_dibutuhkan,
            pr.deskripsi, pr.status_permintaan,
            g.nama_golongan, g.rhesus,
            k.nama_kecamatan,
            f.nama_fasilitas
        FROM permintaan_darah pr
        JOIN golongan_darah g ON g.id = pr.id_golongan_darah
        JOIN kecamatan k ON k.id = pr.id_kecamatan
        LEFT JOIN fasilitas_kesehatan f ON f.id = pr.id_fasilitas
        WHERE pr.status_permintaan = 'menunggu pendonor'
        ORDER BY pr.tanggal_dibutuhkan ASC, pr.id ASC
        LIMIT :lim
    ");
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Mengambil daftar permintaan darah dengan filter status dan pagination.
 */
function list_blood_requests(PDO $pdo, string $statusFilter = '', int $page = 1, int $perPage = REQUESTS_PER_PAGE): array
{
    $allowedStatuses = ['menunggu pendonor', 'pendonor ditemukan', 'terpenuhi', 'dibatalkan', 'kadaluwarsa'];
    $where = '1=1';
    $params = [];

    if ($statusFilter !== '' && in_array($statusFilter, $allowedStatuses, true)) {
        $where = 'pr.status_permintaan = :status';
        $params[':status'] = $statusFilter;
    }

    $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM permintaan_darah pr WHERE {$where}");
    $stmtCount->execute($params);
    $total = (int) $stmtCount->fetchColumn();

    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;

    $stmt = $pdo->prepare("
        SELECT
            pr.id, pr.id_pengguna, pr.nama_pemesan, pr.jumlah_kantong,
            pr.kantong_terisi, pr.kantong_selesai,
            pr.tanggal_dibutuhkan, pr.deskripsi, pr.status_permintaan, pr.tanggal_dibuat,
            g.nama_golongan, g.rhesus,
            k.nama_kecamatan,
            f.nama_fasilitas, f.alamat AS alamat_fasilitas, f.no_telepon AS telepon_fasilitas,
            f.id_kecamatan AS id_kecamatan_fasilitas,
            (SELECT COUNT(*) FROM respon_donor r WHERE r.id_permintaan = pr.id AND r.status_respon != 'dibatalkan') AS total_respon
        FROM permintaan_darah pr
        JOIN golongan_darah g ON g.id = pr.id_golongan_darah
        JOIN kecamatan k ON k.id = pr.id_kecamatan
        LEFT JOIN fasilitas_kesehatan f ON f.id = pr.id_fasilitas
        WHERE {$where}
        ORDER BY
            FIELD(pr.status_permintaan, 'menunggu pendonor', 'pendonor ditemukan', 'terpenuhi', 'kadaluwarsa', 'dibatalkan'),
            pr.tanggal_dibutuhkan ASC,
            pr.id ASC
        LIMIT :limit OFFSET :offset
    ");
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, PDO::PARAM_STR);
    }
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
 * Mengambil detail lengkap satu permintaan darah beserta riwayat status,
 * daftar respons pendonor, dan jadwal donasi terkait.
 */
function get_blood_request_detail(PDO $pdo, int $requestId): ?array
{
    $stmt = $pdo->prepare('
        SELECT
            pr.*,
            g.nama_golongan, g.rhesus,
            k.nama_kecamatan,
            f.nama_fasilitas, f.alamat AS alamat_fasilitas, f.no_telepon AS telepon_fasilitas,
            f.id_kecamatan AS id_kecamatan_fasilitas,
            u.no_telepon AS telepon_pemohon
        FROM permintaan_darah pr
        JOIN golongan_darah g ON g.id = pr.id_golongan_darah
        JOIN kecamatan k ON k.id = pr.id_kecamatan
        JOIN pengguna u ON u.id = pr.id_pengguna
        LEFT JOIN fasilitas_kesehatan f ON f.id = pr.id_fasilitas
        WHERE pr.id = :id
        LIMIT 1
    ');
    $stmt->execute([':id' => $requestId]);
    $request = $stmt->fetch();

    if (!$request) {
        return null;
    }

    $stmtHistory = $pdo->prepare('
        SELECT r.id, r.status_sebelumnya, r.status_baru, r.waktu_perubahan, r.keterangan, u.nama AS pelaku
        FROM riwayat_status_permintaan r
        LEFT JOIN pengguna u ON u.id = r.id_pengguna
        WHERE r.id_permintaan = :pid
        ORDER BY r.waktu_perubahan ASC, r.id ASC
    ');
    $stmtHistory->execute([':pid' => $requestId]);
    $history = $stmtHistory->fetchAll();

    $stmtResponses = $pdo->prepare('
        SELECT
            rd.id, rd.id_permintaan, rd.id_pendonor, rd.tanggal_respon, rd.status_respon, rd.pesan,
            p.id_pengguna AS id_pengguna_pendonor, p.stok,
            u.nama AS nama_pendonor, u.no_telepon AS telepon_pendonor,
            g.nama_golongan, g.rhesus,
            k.nama_kecamatan,
            d.id AS id_donasi, d.tanggal_jadwal, d.status_donasi, d.tanggal_selesai
        FROM respon_donor rd
        JOIN pendonor p ON p.id = rd.id_pendonor
        JOIN pengguna u ON u.id = p.id_pengguna
        JOIN golongan_darah g ON g.id = p.id_golongan_darah
        JOIN kecamatan k ON k.id = u.id_kecamatan
        LEFT JOIN donasi d ON d.id_respon = rd.id
        WHERE rd.id_permintaan = :pid
        ORDER BY FIELD(rd.status_respon, "dikonfirmasi", "menunggu", "tidak dapat dilanjutkan", "dibatalkan"), rd.tanggal_respon ASC
    ');
    $stmtResponses->execute([':pid' => $requestId]);
    $responses = $stmtResponses->fetchAll();

    return [
        'request'   => $request,
        'history'   => $history,
        'responses' => $responses,
    ];
}

/**
 * Mengambil ID golongan darah pendonor yang cocok (harus sama persis dengan golongan darah pasien).
 */
function get_compatible_blood_ids(PDO $pdo, int $patientBloodId): array
{
    $stmt = $pdo->prepare('SELECT id FROM golongan_darah WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $patientBloodId]);
    $id = $stmt->fetchColumn();
    return $id ? [(int) $id] : [];
}

/**
 * Membuat permintaan darah baru, mencatat riwayat status pertama,
 * dan mengirim notifikasi ke pemohon serta pendonor yang cocok.
 */
function create_blood_request(PDO $pdo, int $userId, array $input): array
{
    $namaPemesan = trim((string) ($input['nama_pemesan'] ?? ''));
    $idGolongan = (int) ($input['id_golongan_darah'] ?? 0);
    $jumlahKantong = (int) ($input['jumlah_kantong'] ?? 0);
    $tanggalInput = trim((string) ($input['tanggal_dibutuhkan'] ?? ''));
    $idKecamatan = (int) ($input['id_kecamatan'] ?? 0);
    $idFasilitas = (int) ($input['id_fasilitas'] ?? 0);
    $deskripsi = trim((string) ($input['deskripsi'] ?? ''));

    $errors = [];

    if ($namaPemesan === '' || mb_strlen($namaPemesan) < 3) {
        $errors[] = 'Nama pemesan wajib diisi (minimal 3 karakter).';
    }
    if ($idGolongan <= 0) {
        $errors[] = 'Pilih golongan darah yang dibutuhkan.';
    }
    if ($jumlahKantong <= 0 || $jumlahKantong > 20) {
        $errors[] = 'Jumlah kantong darah harus lebih dari 0 (maksimal 20 kantong).';
    }
    if ($tanggalInput === '') {
        $errors[] = 'Tanggal dibutuhkan wajib diisi.';
    } else {
        $ts = strtotime($tanggalInput);
        if ($ts === false) {
            $errors[] = 'Format tanggal dibutuhkan tidak valid.';
        } elseif (date('Y-m-d', $ts) < date('Y-m-d')) {
            $errors[] = 'Tanggal dibutuhkan tidak boleh di masa lalu.';
        }
    }
    if ($idKecamatan <= 0) {
        $errors[] = 'Pilih kecamatan lokasi kebutuhan.';
    }
    if ($idFasilitas <= 0) {
        $errors[] = 'Pilih fasilitas kesehatan tujuan.';
    }
    if ($deskripsi === '' || mb_strlen($deskripsi) < 5) {
        $errors[] = 'Keterangan kebutuhan wajib diisi.';
    }

    if (!empty($errors)) {
        return ['ok' => false, 'errors' => $errors];
    }

    // Validasi referensi FK
    $stmtGol = $pdo->prepare('SELECT id, nama_golongan, rhesus FROM golongan_darah WHERE id = :id LIMIT 1');
    $stmtGol->execute([':id' => $idGolongan]);
    $bloodRow = $stmtGol->fetch();
    if (!$bloodRow) {
        return ['ok' => false, 'errors' => ['Golongan darah tidak ditemukan.']];
    }

    $stmtKec = $pdo->prepare('SELECT id, nama_kecamatan FROM kecamatan WHERE id = :id LIMIT 1');
    $stmtKec->execute([':id' => $idKecamatan]);
    $kecRow = $stmtKec->fetch();
    if (!$kecRow) {
        return ['ok' => false, 'errors' => ['Kecamatan tidak ditemukan.']];
    }

    $stmtFas = $pdo->prepare('SELECT id, nama_fasilitas FROM fasilitas_kesehatan WHERE id = :id LIMIT 1');
    $stmtFas->execute([':id' => $idFasilitas]);
    $fasRow = $stmtFas->fetch();
    if (!$fasRow) {
        return ['ok' => false, 'errors' => ['Fasilitas kesehatan tidak ditemukan.']];
    }

    $tanggalDibutuhkan = date('Y-m-d 23:59:59', strtotime($tanggalInput));
    if (strlen($tanggalInput) > 10) {
        $tanggalDibutuhkan = date('Y-m-d H:i:s', strtotime($tanggalInput));
    }

    $compatibleBloodIds = get_compatible_blood_ids($pdo, $idGolongan);
    $bloodLabel = format_blood_type($bloodRow['nama_golongan'], $bloodRow['rhesus']);

    try {
        $pdo->beginTransaction();

        $stmtInsert = $pdo->prepare("
            INSERT INTO permintaan_darah (
                id_pengguna, id_golongan_darah, id_kecamatan, id_fasilitas,
                nama_pemesan, jumlah_kantong, tanggal_dibutuhkan, deskripsi, status_permintaan
            ) VALUES (
                :uid, :gol, :kec, :fas,
                :nama, :jumlah, :tgl, :deskripsi, 'menunggu pendonor'
            )
        ");
        $stmtInsert->execute([
            ':uid'       => $userId,
            ':gol'       => $idGolongan,
            ':kec'       => $idKecamatan,
            ':fas'       => $idFasilitas,
            ':nama'      => $namaPemesan,
            ':jumlah'    => $jumlahKantong,
            ':tgl'       => $tanggalDibutuhkan,
            ':deskripsi' => $deskripsi,
        ]);
        $requestId = (int) $pdo->lastInsertId();

        // Catat riwayat status pertama
        $stmtHist = $pdo->prepare("
            INSERT INTO riwayat_status_permintaan (
                id_permintaan, id_pengguna, status_sebelumnya, status_baru, keterangan
            ) VALUES (
                :pid, :uid, NULL, 'menunggu pendonor', 'Permintaan darah baru dibuat.'
            )
        ");
        $stmtHist->execute([
            ':pid' => $requestId,
            ':uid' => $userId,
        ]);

        // Notifikasi untuk pemohon
        $stmtNotif = $pdo->prepare("
            INSERT INTO notifikasi (id_pengguna, id_permintaan, judul, pesan, status_baca)
            VALUES (:uid, :pid, :judul, :pesan, 'belum dibaca')
        ");
        $stmtNotif->execute([
            ':uid'   => $userId,
            ':pid'   => $requestId,
            ':judul' => 'Permintaan darah diterima',
            ':pesan' => "Permintaan darah {$bloodLabel} sebanyak {$jumlahKantong} kantong di {$fasRow['nama_fasilitas']} sedang menunggu pendonor.",
        ]);

        // Simpan satu baris notifikasi per pendonor yang layak (golongan sama, stok tersedia,
        // terverifikasi, aktif, jeda >= 60 hari), diprioritaskan menurut kecamatan fasilitas.
        $stmtMatchNotif = $pdo->prepare("
            INSERT INTO notifikasi (id_pengguna, id_permintaan, judul, pesan, status_baca)
            SELECT
                pd.id_pengguna,
                p.id,
                CONCAT('Butuh darah ', g.nama_golongan, g.rhesus, ' di ', kf.nama_kecamatan),
                CONCAT(
                    p.nama_pemesan, ' membutuhkan ', p.jumlah_kantong, ' kantong darah ',
                    g.nama_golongan, g.rhesus, ' di ', COALESCE(f.nama_fasilitas, 'Fasilitas Kesehatan'),
                    ' sebelum ', DATE_FORMAT(p.tanggal_dibutuhkan, '%d-%m-%Y'), '.'
                ),
                'belum dibaca'
            FROM permintaan_darah p
            JOIN golongan_darah g ON g.id = p.id_golongan_darah
            LEFT JOIN fasilitas_kesehatan f ON f.id = p.id_fasilitas
            JOIN kecamatan kf ON kf.id = COALESCE(f.id_kecamatan, p.id_kecamatan)
            JOIN pendonor pd ON pd.id_golongan_darah = p.id_golongan_darah
            JOIN pengguna u ON u.id = pd.id_pengguna
            LEFT JOIN riwayat_kesehatan rk ON rk.id_pendonor = pd.id
            LEFT JOIN (
                SELECT r.id_pendonor, MAX(d.tanggal_selesai) AS max_selesai
                FROM donasi d
                JOIN respon_donor r ON r.id = d.id_respon
                WHERE d.status_donasi = 'selesai'
                GROUP BY r.id_pendonor
            ) ds ON ds.id_pendonor = pd.id
            WHERE p.id = :pid
              AND pd.stok = 'tersedia'
              AND pd.tanggal_verifikasi IS NOT NULL
              AND u.status_akun = 'aktif'
              AND pd.id_pengguna <> p.id_pengguna
              AND (
                  GREATEST(COALESCE(rk.riwayat_donor_terakhir, ds.max_selesai), COALESCE(ds.max_selesai, rk.riwayat_donor_terakhir)) IS NULL
                  OR DATEDIFF(p.tanggal_dibutuhkan, GREATEST(COALESCE(rk.riwayat_donor_terakhir, ds.max_selesai), COALESCE(ds.max_selesai, rk.riwayat_donor_terakhir))) >= 60
              )
            ORDER BY (u.id_kecamatan = COALESCE(f.id_kecamatan, p.id_kecamatan)) DESC, pd.id ASC
        ");
        $stmtMatchNotif->execute([':pid' => $requestId]);
        $notifiedCount = $stmtMatchNotif->rowCount();

        $pdo->commit();
        return ['ok' => true, 'request_id' => $requestId, 'notified_count' => $notifiedCount];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Create blood request failed: ' . $e->getMessage());
        return ['ok' => false, 'errors' => ['Terjadi kesalahan saat menyimpan permintaan darah.']];
    }
}

/**
 * Pendonor merespons permintaan darah.
 * Penegakan aturan status, diri sendiri, golongan darah, stok tersedia, dan jeda 60 hari
 * dikawal langsung oleh trigger trg_respon_cek serta lapisan aplikasi.
 */
function submit_donor_response(PDO $pdo, int $requestId, int $userId, string $pesan): array
{
    $pesan = trim($pesan);
    if ($pesan === '') {
        $pesan = 'Saya bersedia mendonorkan darah sesuai jadwal.';
    }

    $stmtReq = $pdo->prepare('
        SELECT pr.id, pr.id_pengguna, pr.status_permintaan
        FROM permintaan_darah pr
        WHERE pr.id = :id
        LIMIT 1
    ');
    $stmtReq->execute([':id' => $requestId]);
    $req = $stmtReq->fetch();

    if (!$req) {
        return ['ok' => false, 'error' => 'Permintaan darah tidak ditemukan.'];
    }

    $stmtDonor = $pdo->prepare('SELECT id FROM pendonor WHERE id_pengguna = :uid LIMIT 1');
    $stmtDonor->execute([':uid' => $userId]);
    $donorId = (int) $stmtDonor->fetchColumn();
    if ($donorId <= 0) {
        return ['ok' => false, 'error' => 'Akun Anda belum terdaftar sebagai pendonor.'];
    }

    try {
        $pdo->beginTransaction();

        $stmtIns = $pdo->prepare("
            INSERT INTO respon_donor (id_permintaan, id_pendonor, status_respon, pesan)
            VALUES (:pid, :did, 'menunggu', :pesan)
        ");
        $stmtIns->execute([
            ':pid'   => $requestId,
            ':did'   => $donorId,
            ':pesan' => $pesan,
        ]);

        if ($req['status_permintaan'] === 'menunggu pendonor') {
            $stmtUpd = $pdo->prepare("UPDATE permintaan_darah SET status_permintaan = 'pendonor ditemukan' WHERE id = :id");
            $stmtUpd->execute([':id' => $requestId]);

            $stmtHist = $pdo->prepare("
                INSERT INTO riwayat_status_permintaan (id_permintaan, id_pengguna, status_sebelumnya, status_baru, keterangan)
                VALUES (:pid, :uid, 'menunggu pendonor', 'pendonor ditemukan', 'Pendonor memberikan respons kesediaan.')
            ");
            $stmtHist->execute([':pid' => $requestId, ':uid' => $userId]);
        }

        $stmtNotif = $pdo->prepare("
            INSERT INTO notifikasi (id_pengguna, id_permintaan, judul, pesan, status_baca)
            VALUES (:uid, :pid, 'Pendonor ditemukan', 'Seorang pendonor telah merespons dan bersedia membantu permintaan Anda.', 'belum dibaca')
        ");
        $stmtNotif->execute([
            ':uid' => $req['id_pengguna'],
            ':pid' => $requestId,
        ]);

        $pdo->commit();
        return ['ok' => true];
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $triggerMsg = extract_trigger_error($e);
        if ($triggerMsg !== null) {
            return ['ok' => false, 'error' => $triggerMsg];
        }
        if ((string) ($e->errorInfo[0] ?? $e->getCode()) === '23000') {
            return ['ok' => false, 'error' => 'Anda sudah mengirimkan respons untuk permintaan ini.'];
        }
        error_log('Submit donor response failed: ' . $e->getMessage());
        return ['ok' => false, 'error' => 'Gagal menyimpan respons pendonor.'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Submit donor response failed: ' . $e->getMessage());
        return ['ok' => false, 'error' => 'Gagal menyimpan respons pendonor.'];
    }
}

/**
 * Pemohon mengonfirmasi respons pendonor dan membuat jadwal donasi.
 * Kuota kantong dikawal secara atomik oleh trigger trg_donasi_cek.
 */
function confirm_donor_response(PDO $pdo, int $responId, int $requesterUserId, ?string $tanggalJadwal = null): array
{
    $stmt = $pdo->prepare('
        SELECT
            rd.id, rd.id_permintaan, rd.id_pendonor, rd.status_respon,
            pr.id_pengguna AS requester_id, pr.id_fasilitas, pr.tanggal_dibutuhkan, pr.status_permintaan,
            pr.id_golongan_darah AS req_blood_id,
            p.id_pengguna AS donor_user_id, p.id_golongan_darah AS donor_blood_id
        FROM respon_donor rd
        JOIN permintaan_darah pr ON pr.id = rd.id_permintaan
        JOIN pendonor p ON p.id = rd.id_pendonor
        WHERE rd.id = :rid
        LIMIT 1
    ');
    $stmt->execute([':rid' => $responId]);
    $row = $stmt->fetch();

    if (!$row) {
        return ['ok' => false, 'error' => 'Data respons pendonor tidak ditemukan.'];
    }
    if ((int) $row['requester_id'] !== $requesterUserId) {
        return ['ok' => false, 'error' => 'Anda tidak berwenang mengonfirmasi permintaan ini.'];
    }
    if ((int) $row['donor_blood_id'] !== (int) $row['req_blood_id']) {
        return ['ok' => false, 'error' => 'Golongan darah pendonor tidak sama dengan golongan darah permintaan.'];
    }
    if (in_array($row['status_permintaan'], ['dibatalkan', 'terpenuhi', 'kadaluwarsa'], true)) {
        return ['ok' => false, 'error' => 'Permintaan darah ini sudah tidak aktif.'];
    }
    if ($row['status_respon'] !== 'menunggu') {
        return ['ok' => false, 'error' => 'Respons ini sudah diproses sebelumnya.'];
    }

    $jadwal = $row['tanggal_dibutuhkan'];
    if ($tanggalJadwal !== null && trim($tanggalJadwal) !== '') {
        $ts = strtotime($tanggalJadwal);
        if ($ts !== false) {
            $jadwal = date('Y-m-d H:i:s', $ts);
        }
    }

    try {
        $pdo->beginTransaction();

        // Ubah status_respon menjadi dikonfirmasi terlebih dahulu sebelum menyisipkan donasi
        $stmtUpdResp = $pdo->prepare("UPDATE respon_donor SET status_respon = 'dikonfirmasi' WHERE id = :rid AND status_respon = 'menunggu'");
        $stmtUpdResp->execute([':rid' => $responId]);
        if ($stmtUpdResp->rowCount() === 0) {
            $pdo->rollBack();
            return ['ok' => false, 'error' => 'Respons ini sudah diproses sebelumnya.'];
        }

        $stmtCheckDonasi = $pdo->prepare('SELECT id FROM donasi WHERE id_respon = :rid LIMIT 1');
        $stmtCheckDonasi->execute([':rid' => $responId]);
        if (!$stmtCheckDonasi->fetchColumn()) {
            $stmtInsDonasi = $pdo->prepare("
                INSERT INTO donasi (id_respon, id_fasilitas, tanggal_jadwal, status_donasi)
                VALUES (:rid, :fas, :jadwal, 'terjadwal')
            ");
            $stmtInsDonasi->execute([
                ':rid'    => $responId,
                ':fas'    => $row['id_fasilitas'],
                ':jadwal' => $jadwal,
            ]);
        }

        if ($row['status_permintaan'] === 'menunggu pendonor') {
            $stmtUpdReq = $pdo->prepare("UPDATE permintaan_darah SET status_permintaan = 'pendonor ditemukan' WHERE id = :pid");
            $stmtUpdReq->execute([':pid' => $row['id_permintaan']]);
        }

        $stmtHist = $pdo->prepare("
            INSERT INTO riwayat_status_permintaan (id_permintaan, id_pengguna, status_sebelumnya, status_baru, keterangan)
            VALUES (:pid, :uid, :prev, 'pendonor ditemukan', :ket)
        ");
        $stmtHist->execute([
            ':pid'  => $row['id_permintaan'],
            ':uid'  => $requesterUserId,
            ':prev' => $row['status_permintaan'],
            ':ket'  => 'Pendonor dikonfirmasi dan jadwal donasi dibuat pada ' . format_tanggal_id($jadwal, true) . '.',
        ]);

        $stmtNotif = $pdo->prepare("
            INSERT INTO notifikasi (id_pengguna, id_permintaan, judul, pesan, status_baca)
            VALUES (:uid, :pid, 'Jadwal donasi dikonfirmasi', :pesan, 'belum dibaca')
        ");
        $stmtNotif->execute([
            ':uid'   => $row['donor_user_id'],
            ':pid'   => $row['id_permintaan'],
            ':pesan' => 'Kesediaan donor Anda telah dikonfirmasi. Jadwal donasi tercatat pada ' . format_tanggal_id($jadwal, true) . '.',
        ]);

        $pdo->commit();
        return ['ok' => true, 'request_id' => (int) $row['id_permintaan']];
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $triggerMsg = extract_trigger_error($e);
        if ($triggerMsg !== null) {
            return ['ok' => false, 'error' => $triggerMsg];
        }
        error_log('Confirm donor response failed: ' . $e->getMessage());
        return ['ok' => false, 'error' => 'Gagal mengonfirmasi pendonor.'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Confirm donor response failed: ' . $e->getMessage());
        return ['ok' => false, 'error' => 'Gagal mengonfirmasi pendonor.'];
    }
}

/**
 * Menyelesaikan atau membatalkan jadwal donasi yang sudah dibuat.
 * Penentuan status 'terpenuhi' ditentukan otomatis oleh trigger trg_donasi_hitung
 * berdasarkan kecukupan kantong_selesai >= jumlah_kantong.
 */
function complete_donation(PDO $pdo, int $donasiId, int $actorUserId, string $outcome): array
{
    if (!in_array($outcome, ['selesai', 'tidak dilanjutkan'], true)) {
        return ['ok' => false, 'error' => 'Status hasil donasi tidak valid.'];
    }

    $stmt = $pdo->prepare('
        SELECT
            d.id, d.id_respon, d.status_donasi,
            rd.id_permintaan, rd.id_pendonor,
            pr.id_pengguna AS requester_id, pr.jumlah_kantong, pr.status_permintaan,
            p.id_pengguna AS donor_user_id
        FROM donasi d
        JOIN respon_donor rd ON rd.id = d.id_respon
        JOIN permintaan_darah pr ON pr.id = rd.id_permintaan
        JOIN pendonor p ON p.id = rd.id_pendonor
        WHERE d.id = :did
        LIMIT 1
    ');
    $stmt->execute([':did' => $donasiId]);
    $row = $stmt->fetch();

    if (!$row) {
        return ['ok' => false, 'error' => 'Jadwal donasi tidak ditemukan.'];
    }
    if ((int) $row['requester_id'] !== $actorUserId) {
        return ['ok' => false, 'error' => 'Hanya pemohon permintaan yang dapat memperbarui hasil donasi.'];
    }
    if ($row['status_donasi'] !== 'terjadwal') {
        return ['ok' => false, 'error' => 'Jadwal donasi ini sudah diproses sebelumnya.'];
    }

    try {
        $pdo->beginTransaction();

        if ($outcome === 'selesai') {
            $stmtUpdDon = $pdo->prepare("UPDATE donasi SET status_donasi = 'selesai', tanggal_selesai = NOW() WHERE id = :did");
            $stmtUpdDon->execute([':did' => $donasiId]);

            // Perbarui tanggal donor terakhir pendonor di riwayat_kesehatan
            $pdo->prepare('UPDATE riwayat_kesehatan SET riwayat_donor_terakhir = CURDATE() WHERE id_pendonor = :pid')
                ->execute([':pid' => $row['id_pendonor']]);

            // Baca ulang status permintaan yang telah diperbarui oleh trigger trg_donasi_hitung
            $stmtAfter = $pdo->prepare('SELECT status_permintaan, kantong_selesai, jumlah_kantong FROM permintaan_darah WHERE id = :pid LIMIT 1');
            $stmtAfter->execute([':pid' => $row['id_permintaan']]);
            $after = $stmtAfter->fetch();

            $newStatus = $after ? (string) $after['status_permintaan'] : (string) $row['status_permintaan'];
            $doneBags = $after ? (int) $after['kantong_selesai'] : 1;
            $needBags = $after ? (int) $after['jumlah_kantong'] : (int) $row['jumlah_kantong'];

            if ($newStatus === 'terpenuhi' && $row['status_permintaan'] !== 'terpenuhi') {
                $stmtHist = $pdo->prepare("
                    INSERT INTO riwayat_status_permintaan (id_permintaan, id_pengguna, status_sebelumnya, status_baru, keterangan)
                    VALUES (:pid, :uid, :prev, 'terpenuhi', :ket)
                ");
                $stmtHist->execute([
                    ':pid'  => $row['id_permintaan'],
                    ':uid'  => $actorUserId,
                    ':prev' => $row['status_permintaan'],
                    ':ket'  => "Seluruh kebutuhan {$needBags} kantong darah telah selesai didonorkan.",
                ]);
            } else {
                $stmtHist = $pdo->prepare("
                    INSERT INTO riwayat_status_permintaan (id_permintaan, id_pengguna, status_sebelumnya, status_baru, keterangan)
                    VALUES (:pid, :uid, :prev, :curr, :ket)
                ");
                $stmtHist->execute([
                    ':pid'  => $row['id_permintaan'],
                    ':uid'  => $actorUserId,
                    ':prev' => $row['status_permintaan'],
                    ':curr' => $newStatus,
                    ':ket'  => "1 kantong donasi selesai ({$doneBags}/{$needBags} kantong terpenuhi).",
                ]);
            }

            $stmtNotif = $pdo->prepare("
                INSERT INTO notifikasi (id_pengguna, id_permintaan, judul, pesan, status_baca)
                VALUES (:uid, :pid, :judul, :pesan, 'belum dibaca')
            ");
            $stmtNotif->execute([
                ':uid'   => $row['donor_user_id'],
                ':pid'   => $row['id_permintaan'],
                ':judul' => 'Donasi selesai',
                ':pesan' => 'Terima kasih! Donasi darah Anda telah tercatat selesai.',
            ]);
            if ($newStatus === 'terpenuhi') {
                $stmtNotif->execute([
                    ':uid'   => $row['requester_id'],
                    ':pid'   => $row['id_permintaan'],
                    ':judul' => 'Permintaan terpenuhi',
                    ':pesan' => "Permintaan darah Anda ({$doneBags}/{$needBags} kantong) telah terpenuhi.",
                ]);
            } else {
                $stmtNotif->execute([
                    ':uid'   => $row['requester_id'],
                    ':pid'   => $row['id_permintaan'],
                    ':judul' => 'Progres donasi diperbarui',
                    ':pesan' => "1 kantong donasi selesai ({$doneBags}/{$needBags} kantong terpenuhi).",
                ]);
            }
        } else {
            $stmtUpdDon = $pdo->prepare("UPDATE donasi SET status_donasi = 'tidak dilanjutkan' WHERE id = :did");
            $stmtUpdDon->execute([':did' => $donasiId]);

            $stmtUpdResp = $pdo->prepare("UPDATE respon_donor SET status_respon = 'tidak dapat dilanjutkan' WHERE id = :rid");
            $stmtUpdResp->execute([':rid' => $row['id_respon']]);

            $stmtHist = $pdo->prepare("
                INSERT INTO riwayat_status_permintaan (id_permintaan, id_pengguna, status_sebelumnya, status_baru, keterangan)
                VALUES (:pid, :uid, :prev, :curr, 'Jadwal donasi tidak dilanjutkan.')
            ");
            $stmtHist->execute([
                ':pid'  => $row['id_permintaan'],
                ':uid'  => $actorUserId,
                ':prev' => $row['status_permintaan'],
                ':curr' => $row['status_permintaan'],
            ]);
        }

        $pdo->commit();
        return ['ok' => true, 'request_id' => (int) $row['id_permintaan']];
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $triggerMsg = extract_trigger_error($e);
        if ($triggerMsg !== null) {
            return ['ok' => false, 'error' => $triggerMsg];
        }
        error_log('Complete donation failed: ' . $e->getMessage());
        return ['ok' => false, 'error' => 'Gagal memperbarui status donasi.'];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Complete donation failed: ' . $e->getMessage());
        return ['ok' => false, 'error' => 'Gagal memperbarui status donasi.'];
    }
}

/**
 * Membatalkan permintaan darah oleh pemohon.
 */
function cancel_blood_request(PDO $pdo, int $requestId, int $requesterUserId): array
{
    $stmt = $pdo->prepare('SELECT id, id_pengguna, status_permintaan FROM permintaan_darah WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $requestId]);
    $req = $stmt->fetch();

    if (!$req) {
        return ['ok' => false, 'error' => 'Permintaan darah tidak ditemukan.'];
    }
    if ((int) $req['id_pengguna'] !== $requesterUserId) {
        return ['ok' => false, 'error' => 'Anda tidak berwenang membatalkan permintaan ini.'];
    }
    if (in_array($req['status_permintaan'], ['terpenuhi', 'dibatalkan', 'kadaluwarsa'], true)) {
        return ['ok' => false, 'error' => 'Permintaan darah dengan status ini tidak dapat dibatalkan.'];
    }

    try {
        $pdo->beginTransaction();

        $pdo->prepare("UPDATE permintaan_darah SET status_permintaan = 'dibatalkan' WHERE id = :id")
            ->execute([':id' => $requestId]);

        $pdo->prepare("UPDATE respon_donor SET status_respon = 'dibatalkan' WHERE id_permintaan = :pid AND status_respon = 'menunggu'")
            ->execute([':pid' => $requestId]);

        $pdo->prepare("
            INSERT INTO riwayat_status_permintaan (id_permintaan, id_pengguna, status_sebelumnya, status_baru, keterangan)
            VALUES (:pid, :uid, :prev, 'dibatalkan', 'Permintaan dibatalkan oleh pemohon.')
        ")->execute([
            ':pid'  => $requestId,
            ':uid'  => $requesterUserId,
            ':prev' => $req['status_permintaan'],
        ]);

        $pdo->commit();
        return ['ok' => true];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Cancel request failed: ' . $e->getMessage());
        return ['ok' => false, 'error' => 'Gagal membatalkan permintaan darah.'];
    }
}
