<?php
/**
 * HALAMAN 3 — PENDAFTARAN PENDONOR (Banner foto overlay merah + form 3 kelompok, PDF hal 6–7)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/donor_service.php';

$pdo = getDB();
if (is_logged_in()) {
    redirect_to('profil.php');
}

$pageTitle = 'Jadi Pendonor';
$activePage = 'daftar-pendonor';

$kecamatanList = fetch_kecamatan($pdo);
$golonganList = fetch_golongan_darah($pdo);
$errors = [];

$old = [
    'nama'                      => '',
    'email'                     => '',
    'no_telepon'                => '',
    'tanggal_lahir'             => '',
    'jenis_kelamin'             => 'L',
    'id_kecamatan'              => '',
    'alamat'                    => '',
    'id_golongan_darah'         => '',
    'riwayat_donor_terakhir'    => '',
    'memiliki_riwayat_penyakit' => '0',
    'keterangan_kesehatan'      => '',
    'konsumsi_obat'             => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $default) {
        $old[$key] = trim((string) ($_POST[$key] ?? $default));
    }

    if (!verify_csrf()) {
        $errors[] = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $result = register_donor($pdo, $_POST);
        if ($result['ok']) {
            set_flash('success', 'Pendaftaran pendonor berhasil! Silakan masuk menggunakan email dan kata sandi Anda.');
            redirect_to('login.php');
        }
        $errors = $result['errors'] ?? ['Pendaftaran gagal.'];
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="auth-photo-hero register-banner" style="background-image: url('<?= e(url('assets/images/fasilitas-rs.jpg')) ?>');">
    <div class="container">
        <span class="eyebrow-pill-white">JADI PENDONOR</span>
        <h1>Bergabung bersama kami, dan jadilah penolong saat dibutuhkan.</h1>
        <p>Isi data berikut sekali saja. Kami hanya menghubungi Anda saat ada permintaan yang cocok.</p>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <div class="two-col-sidebar">
            <div class="card form-card">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error" style="margin-bottom: 20px; flex-direction: column; align-items: flex-start;" role="alert">
                        <strong>Periksa kembali isian formulir:</strong>
                        <ul style="margin: 6px 0 0 18px; padding: 0;">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= e(url('daftar-pendonor.php')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="step-heading">
                        <span class="step-num-circle">1</span>
                        <span>Data akun</span>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="nama" class="form-label">Nama lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama sesuai identitas" value="<?= e($old['nama']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="nama@gmail.com" value="<?= e($old['email']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="no_telepon" class="form-label">Nomor telepon</label>
                            <input type="tel" id="no_telepon" name="no_telepon" class="form-control" placeholder="08xx xxxx xxxx" value="<?= e($old['no_telepon']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Kata sandi</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Buat kata sandi (min. 6 karakter)" required minlength="6">
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir" class="form-label">Tanggal lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" value="<?= e($old['tanggal_lahir']) ?>" required>
                        </div>
                        <div class="form-group">
                            <span class="form-label">Jenis kelamin</span>
                            <div class="radio-pill-grid-2">
                                <div class="radio-pill">
                                    <input type="radio" id="jk-l" name="jenis_kelamin" value="L" <?= $old['jenis_kelamin'] === 'L' ? 'checked' : '' ?>>
                                    <label for="jk-l">Laki-laki</label>
                                </div>
                                <div class="radio-pill">
                                    <input type="radio" id="jk-p" name="jenis_kelamin" value="P" <?= $old['jenis_kelamin'] === 'P' ? 'checked' : '' ?>>
                                    <label for="jk-p">Perempuan</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="step-heading">
                        <span class="step-num-circle">2</span>
                        <span>Lokasi</span>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="id_kecamatan" class="form-label">Kecamatan</label>
                            <select id="id_kecamatan" name="id_kecamatan" class="form-control" required>
                                <option value="">Pilih kecamatan</option>
                                <?php foreach ($kecamatanList as $kec): ?>
                                    <option value="<?= (int) $kec['id'] ?>" <?= (string) $kec['id'] === $old['id_kecamatan'] ? 'selected' : '' ?>>
                                        <?= e($kec['nama_kecamatan']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="alamat" class="form-label">Alamat lengkap</label>
                            <input type="text" id="alamat" name="alamat" class="form-control" placeholder="Jl. ... No. ..." value="<?= e($old['alamat']) ?>" required>
                        </div>
                    </div>

                    <div class="step-heading">
                        <span class="step-num-circle">3</span>
                        <span>Golongan darah &amp; kesehatan</span>
                    </div>

                    <div class="form-group" style="margin-bottom: 18px;">
                        <span class="form-label">Golongan darah</span>
                        <div class="radio-pill-grid">
                            <?php foreach ($golonganList as $gol): ?>
                                <div class="radio-pill">
                                    <input type="radio"
                                           id="gol-<?= (int) $gol['id'] ?>"
                                           name="id_golongan_darah"
                                           value="<?= (int) $gol['id'] ?>"
                                           <?= (string) $gol['id'] === $old['id_golongan_darah'] ? 'checked' : '' ?>
                                           required>
                                    <label for="gol-<?= (int) $gol['id'] ?>"><?= e($gol['label']) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="riwayat_donor_terakhir" class="form-label">Donor darah terakhir (opsional)</label>
                            <input type="date" id="riwayat_donor_terakhir" name="riwayat_donor_terakhir" class="form-control" value="<?= e($old['riwayat_donor_terakhir']) ?>">
                        </div>
                        <div class="form-group">
                            <span class="form-label">Memiliki riwayat penyakit?</span>
                            <div class="radio-pill-grid-2">
                                <div class="radio-pill">
                                    <input type="radio" id="penyakit-0" name="memiliki_riwayat_penyakit" value="0" <?= $old['memiliki_riwayat_penyakit'] === '0' ? 'checked' : '' ?>>
                                    <label for="penyakit-0">Tidak</label>
                                </div>
                                <div class="radio-pill">
                                    <input type="radio" id="penyakit-1" name="memiliki_riwayat_penyakit" value="1" <?= $old['memiliki_riwayat_penyakit'] === '1' ? 'checked' : '' ?>>
                                    <label for="penyakit-1">Ya</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="keterangan_kesehatan" class="form-label">Keterangan kesehatan</label>
                            <input type="text" id="keterangan_kesehatan" name="keterangan_kesehatan" class="form-control" placeholder="Contoh: maag ringan, alergi debu" value="<?= e($old['keterangan_kesehatan']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="konsumsi_obat" class="form-label">Sedang mengonsumsi obat?</label>
                            <input type="text" id="konsumsi_obat" name="konsumsi_obat" class="form-control" placeholder="Tidak / sebutkan nama obat" value="<?= e($old['konsumsi_obat']) ?>">
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 18px; margin-top: 26px; flex-wrap: wrap;">
                        <button type="submit" class="btn btn-primary">Daftar</button>
                        <span style="font-size: 13.5px; color: var(--text-muted);">
                            Sudah punya akun? <a href="<?= e(url('login.php')) ?>" style="color: var(--red); font-weight: 700; text-decoration: underline;">Masuk</a>
                        </span>
                    </div>
                </form>
            </div>

            <aside class="side-stack">
                <div class="card side-card">
                    <h3>Kenapa mendaftar?</h3>
                    <ul class="check-list">
                        <li>Dihubungi hanya saat golongan darah Anda dibutuhkan</li>
                        <li>Atur sendiri status stok: tersedia atau tidak tersedia</li>
                        <li>Pantau jadwal dan riwayat donor Anda</li>
                    </ul>
                </div>

                <div class="card side-card is-blush">
                    <h3>Data Anda terjaga</h3>
                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted);">
                        Nomor telepon hanya tampil lengkap kepada pengguna yang sudah masuk. Riwayat kesehatan hanya dipakai untuk menilai kelayakan donor.
                    </p>
                </div>

                <div class="card side-card" style="display: flex; align-items: center; gap: 14px;">
                    <span class="brand-square" aria-hidden="true">
                        <svg width="16" height="20" viewBox="0 0 24 30" fill="none">
                            <path d="M12 1.5C12 1.5 2.5 12.4 2.5 19.5C2.5 24.747 6.753 29 12 29C17.247 29 21.5 24.747 21.5 19.5C21.5 12.4 12 1.5 12 1.5Z" fill="#FFFFFF"/>
                        </svg>
                    </span>
                    <div style="font-size: 13.5px; font-weight: 700;">
                        Satu kantong, satu nyawa. Terima kasih sudah mau membantu!
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
