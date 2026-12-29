<?php
/**
 * HALAMAN 8 — EDIT PROFIL (PDF hal 11)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/donor_service.php';

$pdo = getDB();
require_login('edit-profil.php');

$pageTitle = 'Edit Profil';
$activePage = 'edit-profil';
$authUser = current_user($pdo);

$profileData = get_full_donor_profile($pdo, (int) $authUser['id']);
$profile = $profileData['profile'];
$health = $profileData['health'];
$kecamatanList = fetch_kecamatan($pdo);

$errors = [];
$form = [
    'email'                  => $profile['email'],
    'no_telepon'             => $profile['no_telepon'],
    'id_kecamatan'           => (string) $profile['id_kecamatan'],
    'alamat'                 => $profile['alamat'],
    'riwayat_donor_terakhir' => $health['riwayat_donor_terakhir'] ?? '',
    'keterangan_kesehatan'   => $health['keterangan_kesehatan'] ?? 'Tidak memiliki riwayat penyakit',
    'konsumsi_obat'          => $health['konsumsi_obat'] ?? 'Tidak',
    'stok'                   => $profile['stok'] ?? 'tersedia',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $k => $v) {
        $form[$k] = trim((string) ($_POST[$k] ?? $v));
    }

    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $result = update_donor_profile($pdo, (int) $authUser['id'], $_POST);
        if ($result['ok']) {
            set_flash('success', 'Perubahan profil berhasil disimpan.');
            redirect_to('profil.php');
        }
        $errors = $result['errors'] ?? ['Gagal memperbarui profil.'];
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-red-header">
    <div class="container">
        <span class="eyebrow-pill-white">PROFIL / EDIT</span>
        <h1 class="page-red-title">Edit profil</h1>
        <a href="<?= e(url('profil.php')) ?>" class="page-red-back">&larr; Kembali ke profil</a>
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

                <form method="post" action="<?= e(url('edit-profil.php')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="nama_locked" class="form-label">
                                Nama
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="vertical-align: -1px;" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </label>
                            <input type="text" id="nama_locked" class="form-control" value="<?= e($profile['nama']) ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label for="golongan_locked" class="form-label">
                                Golongan darah
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="vertical-align: -1px;" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </label>
                            <input type="text" id="golongan_locked" class="form-control" value="<?= e($profile['golongan_darah']) ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= e($form['email']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="no_telepon" class="form-label">Nomor telepon</label>
                            <input type="tel" id="no_telepon" name="no_telepon" class="form-control" value="<?= e($form['no_telepon']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" id="alamat" name="alamat" class="form-control" value="<?= e($form['alamat']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="riwayat_donor_terakhir" class="form-label">Donor terakhir</label>
                            <input type="date" id="riwayat_donor_terakhir" name="riwayat_donor_terakhir" class="form-control" value="<?= e($form['riwayat_donor_terakhir']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="konsumsi_obat" class="form-label">Konsumsi obat</label>
                            <input type="text" id="konsumsi_obat" name="konsumsi_obat" class="form-control" value="<?= e($form['konsumsi_obat']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="id_kecamatan" class="form-label">Kecamatan</label>
                            <select id="id_kecamatan" name="id_kecamatan" class="form-control" required>
                                <?php foreach ($kecamatanList as $kec): ?>
                                    <option value="<?= (int) $kec['id'] ?>" <?= (string) $kec['id'] === $form['id_kecamatan'] ? 'selected' : '' ?>>
                                        <?= e($kec['nama_kecamatan']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="keterangan_kesehatan" class="form-label">Riwayat penyakit</label>
                            <input type="text" id="keterangan_kesehatan" name="keterangan_kesehatan" class="form-control" value="<?= e($form['keterangan_kesehatan']) ?>" placeholder="Contoh: Tidak memiliki riwayat penyakit">
                        </div>

                        <div class="form-group">
                            <label for="stok" class="form-label">Status stok darah</label>
                            <select id="stok" name="stok" class="form-control">
                                <option value="tersedia" <?= $form['stok'] === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                <option value="tidak tersedia" <?= $form['stok'] === 'tidak tersedia' ? 'selected' : '' ?>>Tidak tersedia</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; margin-top: 26px;">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="<?= e(url('profil.php')) ?>" class="btn btn-outline">Batal</a>
                    </div>
                </form>
            </div>

            <aside class="side-stack">
                <div class="card side-card is-blush">
                    <h3>Nama &amp; golongan darah terkunci</h3>
                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted);">
                        Data ini dipakai untuk mencocokkan permintaan dan diverifikasi petugas. Hubungi fasilitas kesehatan jika perlu mengubahnya.
                    </p>
                </div>

                <div class="card side-card">
                    <h3>Sedang tidak bisa donor?</h3>
                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted);">
                        Ubah status stok menjadi &ldquo;Tidak tersedia&rdquo; agar Anda tidak menerima permintaan sampai siap kembali.
                    </p>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
