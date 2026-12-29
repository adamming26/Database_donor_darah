<?php
/**
 * Script migrasi database idempoten untuk Donor Darah Kendari:
 * 1. Memperluas kolom pengguna.password ke VARCHAR(255) & meng-hash password plaintext.
 * 2. Menambahkan UNIQUE constraint uq_riwayat_pendonor pada riwayat_kesehatan(id_pendonor).
 * 3. Menambahkan kolom kantong_terisi & kantong_selesai pada permintaan_darah + backfill.
 * 4. Memasang 4 trigger MySQL (trg_respon_cek, trg_donasi_cek, trg_donasi_tanggal, trg_donasi_hitung).
 * 5. Mengenkripsi catatan medis plaintext (keterangan_kesehatan & konsumsi_obat) dengan sodium_crypto_secretbox.
 *
 * Dapat dijalankan melalui CLI: php database/migrate.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

$pdo = getDB();

try {
    // 1. Cek panjang kolom password saat ini
    $stmtCol = $pdo->query("
        SELECT CHARACTER_MAXIMUM_LENGTH
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'pengguna'
          AND COLUMN_NAME = 'password'
    ");
    $maxLen = (int) $stmtCol->fetchColumn();

    if ($maxLen < 255) {
        $pdo->exec("ALTER TABLE `pengguna` MODIFY COLUMN `password` VARCHAR(255) NOT NULL");
        echo "[OK] Kolom pengguna.password diperluas menjadi VARCHAR(255).\n";
    } else {
        echo "[SKIP] Kolom pengguna.password sudah VARCHAR({$maxLen}).\n";
    }

    // 2. Hash password plaintext yang belum berupa hash password_hash()
    $stmtUsers = $pdo->query("SELECT id, email, password FROM pengguna");
    $users = $stmtUsers->fetchAll();

    $updated = 0;
    $stmtUpdate = $pdo->prepare("UPDATE pengguna SET password = :hash WHERE id = :id");

    $pdo->beginTransaction();
    foreach ($users as $user) {
        $info = password_get_info($user['password']);
        if (($info['algo'] ?? null) === null || ($info['algo'] ?? 0) === 0) {
            $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
            $stmtUpdate->execute([
                ':hash' => $hashed,
                ':id'   => $user['id'],
            ]);
            $updated++;
        }
    }
    $pdo->commit();
    echo "[OK] {$updated} password akun di-hash.\n";

    // 3. Unique constraint pada riwayat_kesehatan(id_pendonor)
    $stmtIdx = $pdo->query("
        SELECT COUNT(*)
        FROM information_schema.TABLE_CONSTRAINTS
        WHERE CONSTRAINT_SCHEMA = DATABASE()
          AND TABLE_NAME = 'riwayat_kesehatan'
          AND CONSTRAINT_NAME = 'uq_riwayat_pendonor'
    ");
    if ((int) $stmtIdx->fetchColumn() === 0) {
        // Bersihkan duplikat bila ada (sisakan baris terbaru)
        $pdo->exec("
            DELETE rk1 FROM riwayat_kesehatan rk1
            INNER JOIN riwayat_kesehatan rk2
               ON rk1.id_pendonor = rk2.id_pendonor
              AND rk1.id < rk2.id
        ");
        $pdo->exec("ALTER TABLE `riwayat_kesehatan` ADD CONSTRAINT `uq_riwayat_pendonor` UNIQUE (`id_pendonor`)");
        echo "[OK] Constraint uq_riwayat_pendonor ditambahkan pada riwayat_kesehatan.\n";
    } else {
        echo "[SKIP] Constraint uq_riwayat_pendonor sudah ada.\n";
    }

    // 4. Kolom kantong_terisi & kantong_selesai pada permintaan_darah + backfill
    $stmtCols = $pdo->query("
        SELECT COLUMN_NAME
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'permintaan_darah'
          AND COLUMN_NAME IN ('kantong_terisi', 'kantong_selesai')
    ");
    $existingCols = $stmtCols->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('kantong_terisi', $existingCols, true)) {
        $pdo->exec("ALTER TABLE `permintaan_darah` ADD COLUMN `kantong_terisi` INT NOT NULL DEFAULT 0 AFTER `jumlah_kantong`");
        echo "[OK] Kolom kantong_terisi ditambahkan.\n";
    }
    if (!in_array('kantong_selesai', $existingCols, true)) {
        $pdo->exec("ALTER TABLE `permintaan_darah` ADD COLUMN `kantong_selesai` INT NOT NULL DEFAULT 0 AFTER `kantong_terisi`");
        echo "[OK] Kolom kantong_selesai ditambahkan.\n";
    }

    $pdo->exec("
        UPDATE `permintaan_darah` p SET
            `kantong_terisi` = (
                SELECT COUNT(*)
                FROM `donasi` d
                JOIN `respon_donor` r ON r.id = d.id_respon
                WHERE r.id_permintaan = p.id
                  AND d.status_donasi <> 'tidak dilanjutkan'
            ),
            `kantong_selesai` = (
                SELECT COUNT(*)
                FROM `donasi` d
                JOIN `respon_donor` r ON r.id = d.id_respon
                WHERE r.id_permintaan = p.id
                  AND d.status_donasi = 'selesai'
            )
    ");
    echo "[OK] Nilai kantong_terisi dan kantong_selesai disinkronkan.\n";

    // 5. Pasang 4 trigger integritas proses
    $triggers = [
        'trg_respon_cek' => "
            CREATE TRIGGER `trg_respon_cek` BEFORE INSERT ON `respon_donor`
            FOR EACH ROW
            BEGIN
                DECLARE v_pemohon, v_gol_minta, v_user, v_gol_donor INT;
                DECLARE v_butuh, v_terakhir, v_selesai DATETIME;
                DECLARE v_status, v_stok VARCHAR(30);

                SELECT id_pengguna, id_golongan_darah, status_permintaan, tanggal_dibutuhkan
                  INTO v_pemohon, v_gol_minta, v_status, v_butuh
                  FROM permintaan_darah WHERE id = NEW.id_permintaan;

                SELECT id_pengguna, id_golongan_darah, stok
                  INTO v_user, v_gol_donor, v_stok
                  FROM pendonor WHERE id = NEW.id_pendonor;

                SELECT MAX(riwayat_donor_terakhir)
                  INTO v_terakhir
                  FROM riwayat_kesehatan WHERE id_pendonor = NEW.id_pendonor;

                SELECT MAX(d.tanggal_selesai)
                  INTO v_selesai
                  FROM donasi d
                  JOIN respon_donor r ON r.id = d.id_respon
                  WHERE r.id_pendonor = NEW.id_pendonor AND d.status_donasi = 'selesai';

                SET v_terakhir = GREATEST(
                    COALESCE(v_terakhir, v_selesai),
                    COALESCE(v_selesai, v_terakhir)
                );

                IF v_status IS NULL OR v_status NOT IN ('menunggu pendonor', 'pendonor ditemukan') THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Permintaan sudah ditutup';
                ELSEIF v_user = v_pemohon THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tidak bisa merespons permintaan sendiri';
                ELSEIF v_gol_donor <> v_gol_minta THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Golongan darah berbeda';
                ELSEIF v_stok IS NULL OR v_stok <> 'tersedia' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Pendonor tidak tersedia';
                ELSEIF v_terakhir IS NOT NULL AND DATEDIFF(v_butuh, v_terakhir) < 60 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jeda donor belum 60 hari';
                END IF;
            END
        ",
        'trg_donasi_cek' => "
            CREATE TRIGGER `trg_donasi_cek` BEFORE INSERT ON `donasi`
            FOR EACH ROW
            BEGIN
                DECLARE v_minta INT;
                DECLARE v_status_respon VARCHAR(30);

                SELECT id_permintaan, status_respon
                  INTO v_minta, v_status_respon
                  FROM respon_donor WHERE id = NEW.id_respon;

                IF v_status_respon IS NULL OR v_status_respon <> 'dikonfirmasi' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Respons belum dikonfirmasi';
                END IF;

                IF NEW.tanggal_selesai IS NOT NULL AND NEW.tanggal_selesai > NOW() THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tanggal selesai di masa depan';
                END IF;

                UPDATE permintaan_darah
                   SET kantong_terisi = kantong_terisi + 1
                 WHERE id = v_minta AND kantong_terisi < jumlah_kantong;

                IF ROW_COUNT() = 0 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jumlah kantong sudah terisi';
                END IF;
            END
        ",
        'trg_donasi_tanggal' => "
            CREATE TRIGGER `trg_donasi_tanggal` BEFORE UPDATE ON `donasi`
            FOR EACH ROW
            BEGIN
                IF NEW.tanggal_selesai IS NOT NULL AND NEW.tanggal_selesai > NOW() THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tanggal selesai di masa depan';
                END IF;
            END
        ",
        'trg_donasi_hitung' => "
            CREATE TRIGGER `trg_donasi_hitung` AFTER UPDATE ON `donasi`
            FOR EACH ROW
            BEGIN
                DECLARE v_minta INT;
                SELECT id_permintaan INTO v_minta FROM respon_donor WHERE id = NEW.id_respon;

                IF NEW.status_donasi = 'selesai' AND NOT (OLD.status_donasi <=> 'selesai') THEN
                    UPDATE permintaan_darah
                       SET kantong_selesai = kantong_selesai + 1,
                           status_permintaan = IF(kantong_selesai >= jumlah_kantong,
                                                  'terpenuhi', 'pendonor ditemukan')
                     WHERE id = v_minta;
                ELSEIF NEW.status_donasi = 'tidak dilanjutkan'
                   AND NOT (OLD.status_donasi <=> 'tidak dilanjutkan') THEN
                    UPDATE permintaan_darah
                       SET kantong_terisi = GREATEST(0, kantong_terisi - 1)
                     WHERE id = v_minta;
                END IF;
            END
        ",
    ];

    foreach ($triggers as $name => $ddl) {
        $pdo->exec("DROP TRIGGER IF EXISTS `{$name}`");
        $pdo->exec($ddl);
    }
    echo "[OK] 4 trigger integritas proses dipasang.\n";

    // 6. Enkripsi riwayat medis plaintext yang tersisa dengan sodium_crypto_secretbox
    $stmtHealthRows = $pdo->query("SELECT id, keterangan_kesehatan, konsumsi_obat FROM riwayat_kesehatan");
    $healthRows = $stmtHealthRows->fetchAll();

    $encCount = 0;
    $stmtUpdHealth = $pdo->prepare("
        UPDATE riwayat_kesehatan
           SET keterangan_kesehatan = :ket,
               konsumsi_obat = :obat
         WHERE id = :id
    ");

    $pdo->beginTransaction();
    foreach ($healthRows as $hr) {
        $ket = (string) ($hr['keterangan_kesehatan'] ?? '');
        $obat = (string) ($hr['konsumsi_obat'] ?? '');
        if (!str_starts_with($ket, 'enc:v1:') || !str_starts_with($obat, 'enc:v1:')) {
            $stmtUpdHealth->execute([
                ':ket'  => encrypt_medical_field($ket),
                ':obat' => encrypt_medical_field($obat),
                ':id'   => $hr['id'],
            ]);
            $encCount++;
        }
    }
    $pdo->commit();
    echo "[OK] {$encCount} baris riwayat_kesehatan dienkripsi (sodium_crypto_secretbox).\n";
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "[ERROR] Migrasi gagal: " . $e->getMessage() . "\n");
    exit(1);
}
