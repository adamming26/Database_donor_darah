-- Migrasi 001: Perluas kolom password pengguna agar mendukung password_hash() PHP (bcrypt/argon2)
-- Aman dijalankan ulang tanpa menghapus data atau mengubah relasi tabel.

USE `donor_darah_kdi`;

ALTER TABLE `pengguna`
    MODIFY COLUMN `password` VARCHAR(255) NOT NULL;
