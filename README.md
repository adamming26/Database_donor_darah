# Donor Darah Kendari

Aplikasi web untuk mempertemukan pemohon darah dengan pendonor di Kota Kendari, Sulawesi Tenggara. Aplikasi ini ditulis dengan PHP tanpa framework dan memakai basis data MySQL `donor_darah_kdi`.

## Fitur

- Pendaftaran pendonor beserta riwayat kesehatan
- Pencarian pendonor menurut kecamatan, golongan darah, dan ketersediaan
- Pembuatan, pemantauan, dan pembatalan permintaan darah
- Respons pendonor, konfirmasi jadwal donasi, dan pencatatan hasilnya
- Notifikasi dan riwayat status permintaan
- Verifikasi pendonor oleh petugas fasilitas kesehatan

## Kebutuhan

- PHP 8.0 atau lebih baru dengan ekstensi `pdo_mysql`, `mbstring`, dan `sodium`
- MySQL 8.4
- Apache, misalnya lewat Laragon

## Instalasi

1. Clone repositori ke folder web server (di Laragon: `C:\laragon\www`).

   ```bash
   git clone https://github.com/adamming26/Database_donor_darah.git
   cd Database_donor_darah
   ```

2. Impor basis data. File SQL ini membuat database `donor_darah_kdi`, tabel, trigger, dan data contoh. Tabel lama dengan nama yang sama akan dihapus.

   ```bash
   mysql -u root -p -e "source database/donor_darah_kdi_terbaru.sql"
   ```

3. Sesuaikan koneksi bila perlu, lalu buka `http://localhost/Database_donor_darah/`.

## Konfigurasi

Nilai berikut dibaca dari environment variable.

| Variabel | Nilai bawaan | Kegunaan |
|---|---|---|
| `DB_HOST` | `127.0.0.1` | Alamat server MySQL |
| `DB_PORT` | `3306` | Port MySQL |
| `DB_NAME` | `donor_darah_kdi` | Nama database |
| `DB_USER` | `root` | Pengguna database |
| `DB_PASS` | kosong | Kata sandi database |
| `STAFF_VERIFICATION_PIN` | `PMI-KDI-2026` | PIN halaman `verifikasi-petugas.php` |
| `DONOR_ENC_KEY` | isi `config/encryption.key` | Kunci 32 byte (base64) untuk data medis |

## Migrasi database lama

Database yang diimpor dari file SQL di atas sudah lengkap. Jalankan perintah ini hanya untuk memperbarui database versi lama:

```bash
php database/migrate.php
```

Skrip tersebut memperluas kolom kata sandi dan meng-hash kata sandi polos, menambah penghitung kantong, memasang trigger, serta mengenkripsi catatan medis. Data riwayat kesehatan ganda untuk pendonor yang sama akan dihapus, jadi cadangkan database lebih dulu.

## Aturan di basis data

| Trigger | Fungsi |
|---|---|
| `trg_respon_cek` | Menolak respons jika permintaan sudah ditutup, pendonor adalah pemohon, golongan darah berbeda, pendonor tidak tersedia, atau jeda donor belum 60 hari |
| `trg_donasi_cek` | Memastikan respons sudah dikonfirmasi dan kantong belum penuh |
| `trg_donasi_tanggal` | Menolak tanggal selesai di masa depan |
| `trg_donasi_hitung` | Menghitung kantong dan memperbarui status permintaan |

Golongan darah dan rhesus pendonor harus sama persis dengan permintaan.

## Struktur folder

```
actions/    pemroses aksi dari formulir
assets/     CSS, JavaScript, dan gambar
config/     konfigurasi aplikasi, database, dan kunci enkripsi
database/   file SQL dan skrip migrasi
includes/   autentikasi, fungsi bantu, dan logika layanan
*.php       halaman aplikasi
```

## Keamanan

Kata sandi disimpan dengan `password_hash()`, formulir dilindungi token CSRF, kueri memakai prepared statement PDO, dan catatan medis dienkripsi dengan `sodium_crypto_secretbox`. Berkas `.htaccess` menutup akses langsung ke `config/`, `database/`, dan `includes/` pada Apache.

Kunci enkripsi dan PIN bawaan di repositori ini hanya untuk pengembangan lokal. Ganti keduanya sebelum aplikasi dipakai dengan data asli.
