-- Migrasi 002: Penambahan kunci unik riwayat_kesehatan, penghitung kantong pada
-- permintaan_darah, dan 4 trigger penegak integritas proses di MySQL 8.4.

USE `donor_darah_kdi`;

ALTER TABLE `riwayat_kesehatan`
    ADD CONSTRAINT `uq_riwayat_pendonor` UNIQUE (`id_pendonor`);

ALTER TABLE `permintaan_darah`
    ADD COLUMN `kantong_terisi` INT NOT NULL DEFAULT 0 AFTER `jumlah_kantong`,
    ADD COLUMN `kantong_selesai` INT NOT NULL DEFAULT 0 AFTER `kantong_terisi`;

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
    );

DROP TRIGGER IF EXISTS `trg_respon_cek`;
DROP TRIGGER IF EXISTS `trg_donasi_cek`;
DROP TRIGGER IF EXISTS `trg_donasi_tanggal`;
DROP TRIGGER IF EXISTS `trg_donasi_hitung`;

DELIMITER $$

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
END$$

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

    -- Satu UPDATE bersyarat: aman saat dua konfirmasi datang bersamaan
    UPDATE permintaan_darah
       SET kantong_terisi = kantong_terisi + 1
     WHERE id = v_minta AND kantong_terisi < jumlah_kantong;

    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jumlah kantong sudah terisi';
    END IF;
END$$

CREATE TRIGGER `trg_donasi_tanggal` BEFORE UPDATE ON `donasi`
FOR EACH ROW
BEGIN
    IF NEW.tanggal_selesai IS NOT NULL AND NEW.tanggal_selesai > NOW() THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tanggal selesai di masa depan';
    END IF;
END$$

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
END$$

DELIMITER ;
