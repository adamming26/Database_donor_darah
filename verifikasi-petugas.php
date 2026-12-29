<?php
/**
 * HALAMAN VERIFIKASI PETUGAS — Mengisi tanggal_verifikasi & konfirmasi golongan darah pendonor.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/donor_service.php';

$pdo = getDB();
$pageTitle = 'Verifikasi Petugas';
$activePage = 'verifikasi-petugas';
$authUser = current_user($pdo);

$pinError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'staff_login') {
    if (!verify_csrf()) {
        $pinError = 'Sesi formulir tidak valid.';
    } else {
        $pin = trim((string) ($_POST['staff_pin'] ?? ''));
        if (hash_equals(STAFF_VERIFICATION_PIN, $pin)) {
            $_SESSION['staff_verified'] = true;
            set_flash('success', 'Akses verifikasi petugas aktif.');
            redirect_to('verifikasi-petugas.php');
        }
        $pinError = 'Kode PIN petugas salah.';
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'staff_logout') {
    if (verify_csrf()) {
        unset($_SESSION['staff_verified']);
    }
    redirect_to('verifikasi-petugas.php');
}

$isStaff = !empty($_SESSION['staff_verified']);
$filter = trim((string) ($_GET['filter'] ?? 'pending'));
if (!in_array($filter, ['pending', 'verified', 'all'], true)) {
    $filter = 'pending';
}

$golonganList = fetch_golongan_darah($pdo);
$donors = $isStaff ? list_donors_for_verification($pdo, $filter) : [];

require __DIR__ . '/includes/header.php';
?>

<section class="page-red-header">
    <div class="container">
        <div class="page-red-header-flex">
            <div>
                <span class="eyebrow-pill-white">PETUGAS FASILITAS KESEHATAN</span>
                <h1 class="page-red-title">Verifikasi pendonor</h1>
                <p class="page-red-subtitle">Validasi golongan darah hasil pemeriksaan laboratorium dan tetapkan tanggal verifikasi pendonor.</p>
            </div>
            <?php if ($isStaff): ?>
                <form method="post" action="<?= e(url('verifikasi-petugas.php')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="staff_logout">
                    <button type="submit" class="btn btn-white btn-sm">Tutup Sesi Petugas</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <?php if (!$isStaff): ?>
            <div class="card" style="max-width: 460px; margin: 0 auto; padding: 30px;">
                <h2 style="font-size: 20px; font-weight: 800; margin: 0 0 8px 0;">Masuk Petugas Verifikasi</h2>
                <p class="section-sub" style="font-size: 13.5px; margin-bottom: 18px;">
                    Halaman ini khusus untuk petugas PMI atau fasilitas kesehatan guna memverifikasi golongan darah pendonor baru.
                </p>

                <?php if ($pinError !== ''): ?>
                    <div class="alert alert-error" style="margin-bottom: 14px;" role="alert">
                        <span><?= e($pinError) ?></span>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= e(url('verifikasi-petugas.php')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="staff_login">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="staff_pin" class="form-label">PIN Petugas</label>
                        <input type="password" id="staff_pin" name="staff_pin" class="form-control" placeholder="Masukkan PIN petugas" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Buka Panel Verifikasi</button>
                </form>
            </div>
        <?php else: ?>
            <div class="filter-pills">
                <a href="<?= e(url('verifikasi-petugas.php?filter=pending')) ?>" class="filter-pill <?= $filter === 'pending' ? 'active' : '' ?>">Menunggu Verifikasi</a>
                <a href="<?= e(url('verifikasi-petugas.php?filter=verified')) ?>" class="filter-pill <?= $filter === 'verified' ? 'active' : '' ?>">Sudah Terverifikasi</a>
                <a href="<?= e(url('verifikasi-petugas.php?filter=all')) ?>" class="filter-pill <?= $filter === 'all' ? 'active' : '' ?>">Semua Pendonor</a>
            </div>

            <?php if (empty($donors)): ?>
                <div class="card" style="padding: 36px; text-align: center;">
                    <p style="margin: 0; font-weight: 700;">Tidak ada data pendonor pada filter ini.</p>
                </div>
            <?php else: ?>
                <div class="donor-grid">
                    <?php foreach ($donors as $d): ?>
                        <?php
                        $isVerified = !empty($d['tanggal_verifikasi']);
                        $bloodLabel = format_blood_type($d['nama_golongan'], $d['rhesus']);
                        ?>
                        <div class="card" style="padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span class="blood-square <?= $isVerified ? 'is-active' : '' ?>"><?= e($bloodLabel) ?></span>
                                    <div>
                                        <div class="donor-name"><?= e($d['nama']) ?></div>
                                        <div class="donor-loc">Kecamatan <?= e($d['nama_kecamatan']) ?> &middot; <?= e(format_phone($d['no_telepon'])) ?></div>
                                    </div>
                                </div>
                                <span class="badge <?= $isVerified ? 'badge-shape-solid' : 'badge-shape-hollow' ?>">
                                    <?= $isVerified ? 'Terverifikasi ' . e(format_tanggal_id($d['tanggal_verifikasi'], true)) : 'Belum verifikasi' ?>
                                </span>
                            </div>

                            <form method="post" action="<?= e(url('actions/verifikasi_pendonor.php')) ?>" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id_pendonor" value="<?= (int) $d['id_pendonor'] ?>">
                                <select name="id_golongan_darah" class="form-control" style="height: 38px; width: auto; min-width: 110px;">
                                    <?php foreach ($golonganList as $g): ?>
                                        <option value="<?= (int) $g['id'] ?>" <?= (int) $g['id'] === (int) $d['id_golongan_darah'] ? 'selected' : '' ?>>
                                            Gol. <?= e($g['label']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <?= $isVerified ? 'Perbarui Verifikasi' : 'Verifikasi Sekarang' ?>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
