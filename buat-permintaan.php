<?php
/**
 * HALAMAN 6 — BUAT PERMINTAAN DARAH (PDF hal 8)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/request_service.php';

$pdo = getDB();
require_login('buat-permintaan.php');

$pageTitle = 'Buat Permintaan Darah';
$activePage = 'permintaan-darah';
$authUser = current_user($pdo);

$kecamatanList = fetch_kecamatan($pdo);
$golonganList = fetch_golongan_darah($pdo);
$fasilitasList = fetch_fasilitas_kesehatan($pdo, true);
$compatMap = blood_compatibility_map();

$errors = [];
$old = [
    'nama_pemesan'       => $authUser['nama'] ?? '',
    'id_golongan_darah'  => (string) ($_GET['golongan'] ?? ''),
    'jumlah_kantong'     => '1',
    'tanggal_dibutuhkan' => date('Y-m-d', strtotime('+1 day')),
    'id_kecamatan'       => (string) ($_GET['kecamatan'] ?? ($authUser['id_kecamatan'] ?? '')),
    'id_fasilitas'       => '',
    'deskripsi'          => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $val) {
        $old[$key] = trim((string) ($_POST[$key] ?? $val));
    }

    if (!verify_csrf()) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $result = create_blood_request($pdo, (int) $authUser['id'], $_POST);
        if ($result['ok']) {
            $notifMsg = 'Permintaan darah berhasil dibuat.';
            if (!empty($result['notified_count'])) {
                $notifMsg .= ' Notifikasi telah dikirim ke ' . (int) $result['notified_count'] . ' pendonor dengan golongan darah yang sama.';
            }
            set_flash('success', $notifMsg);
            redirect_to('permintaan-darah.php?id=' . (int) $result['request_id']);
        }
        $errors = $result['errors'] ?? ['Gagal membuat permintaan darah.'];
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-red-header">
    <div class="container">
        <span class="eyebrow-pill-white">PERMINTAAN DARAH / BUAT PERMINTAAN</span>
        <h1 class="page-red-title">Buat permintaan darah</h1>
        <p class="page-red-subtitle">Pendonor dengan golongan darah yang sama di sekitar fasilitas kesehatan akan menerima notifikasi.</p>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <div class="two-col-sidebar">
            <div class="card form-card">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error" style="margin-bottom: 20px; flex-direction: column; align-items: flex-start;" role="alert">
                        <strong>Mohon periksa isian berikut:</strong>
                        <ul style="margin: 6px 0 0 18px; padding: 0;">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= e(url('buat-permintaan.php')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group" style="margin-bottom: 18px;">
                        <label for="nama_pemesan" class="form-label">Nama pemesan</label>
                        <input type="text" id="nama_pemesan" name="nama_pemesan" class="form-control" value="<?= e($old['nama_pemesan']) ?>" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 18px;">
                        <span class="form-label">Golongan darah yang dibutuhkan</span>
                        <div class="radio-pill-grid">
                            <?php foreach ($golonganList as $gol): ?>
                                <div class="radio-pill">
                                    <input type="radio"
                                           id="req-gol-<?= (int) $gol['id'] ?>"
                                           name="id_golongan_darah"
                                           value="<?= (int) $gol['id'] ?>"
                                           <?= (string) $gol['id'] === $old['id_golongan_darah'] ? 'checked' : '' ?>
                                           required>
                                    <label for="req-gol-<?= (int) $gol['id'] ?>"><?= e($gol['label']) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-grid-2" style="margin-bottom: 18px;">
                        <div class="form-group">
                            <label for="jumlah_kantong" class="form-label">Jumlah kantong</label>
                            <input type="number" id="jumlah_kantong" name="jumlah_kantong" class="form-control" min="1" max="20" value="<?= e($old['jumlah_kantong']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_dibutuhkan" class="form-label">Tanggal dibutuhkan</label>
                            <input type="date" id="tanggal_dibutuhkan" name="tanggal_dibutuhkan" class="form-control" min="<?= e(date('Y-m-d')) ?>" value="<?= e($old['tanggal_dibutuhkan']) ?>" required>
                        </div>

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
                            <label for="id_fasilitas" class="form-label">Fasilitas kesehatan (RS &amp; Puskesmas)</label>
                            <select id="id_fasilitas" name="id_fasilitas" class="form-control" data-smart-sort="1" required>
                                <option value="">Pilih fasilitas kesehatan</option>
                                <?php foreach ($fasilitasList as $fas): ?>
                                    <option value="<?= (int) $fas['id'] ?>"
                                            data-kecamatan="<?= (int) $fas['id_kecamatan'] ?>"
                                            <?= (string) $fas['id'] === $old['id_fasilitas'] ? 'selected' : '' ?>>
                                        <?= e($fas['nama_fasilitas']) ?> (<?= e($fas['nama_kecamatan']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 22px;">
                        <label for="deskripsi" class="form-label">Keterangan kebutuhan</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Contoh: Membutuhkan darah untuk pasien operasi" required><?= e($old['deskripsi']) ?></textarea>
                    </div>

                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <button type="submit" class="btn btn-primary">Kirim permintaan</button>
                        <a href="<?= e(url('permintaan-darah.php')) ?>" class="btn btn-outline">Batal</a>
                    </div>
                </form>
            </div>

            <aside class="side-stack">
                <div class="card compat-card">
                    <h3>Kecocokan golongan darah</h3>
                    <p class="section-sub" style="font-size: 13px;">Pada sistem ini, pendonor hanya dapat mendonor ke pasien dengan golongan darah yang sama persis.</p>

                    <table class="compat-table">
                        <thead>
                            <tr>
                                <th>Pasien</th>
                                <th>Dapat menerima dari</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($compatMap as $patient => $donors): ?>
                                <tr>
                                    <td><?= e($patient) ?></td>
                                    <td>Hanya <?= e(implode(', ', $donors)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card side-card is-blush" style="display: flex; gap: 12px; align-items: flex-start;">
                    <span class="banner-check-dot" style="width: 20px; height: 20px; font-size: 11px;">!</span>
                    <div style="font-size: 13px; line-height: 1.5; color: var(--text);">
                        Permintaan dengan tanggal terlewat akan otomatis berstatus kedaluwarsa. Anda bisa membatalkannya kapan saja.
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
