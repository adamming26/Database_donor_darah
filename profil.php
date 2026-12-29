<?php
/**
 * HALAMAN 7 — PROFIL PENDONOR (PDF hal 10)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/donor_service.php';
require_once __DIR__ . '/includes/request_service.php';

$pdo = getDB();
require_login('profil.php');
sync_expired_requests($pdo);

$pageTitle = 'Profil';
$activePage = 'profil';
$authUser = current_user($pdo);

$profileData = get_full_donor_profile($pdo, (int) $authUser['id']);
$profile = $profileData['profile'];
$health = $profileData['health'];
$donations = $profileData['donations'];
$responses = $profileData['responses'];
$myRequests = $profileData['my_requests'];
$notifData = fetch_user_notifications($pdo, (int) $authUser['id'], 15);

$lastDonation = $health['riwayat_donor_terakhir'] ?? null;
$interval = donor_interval_status($lastDonation);
$isStockAvailable = ($profile['stok'] ?? 'tidak tersedia') === 'tersedia';

require __DIR__ . '/includes/header.php';
?>

<section class="page-red-header">
    <div class="container">
        <div class="page-red-header-flex">
            <div>
                <span class="eyebrow-pill-white">AKUN PENDONOR</span>
                <h1 class="page-red-title">Profil</h1>
                <p class="page-red-subtitle"><?= e($profile['nama']) ?> &middot; Kecamatan <?= e($profile['nama_kecamatan']) ?>, Kendari</p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="<?= e(url('buat-permintaan.php')) ?>" class="btn btn-hero-outline btn-sm">+ Buat permintaan</a>
                <a href="<?= e(url('edit-profil.php')) ?>" class="btn btn-white btn-sm">Edit profil &raquo;</a>
            </div>
        </div>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <div class="profile-banner-clean">
            <span class="banner-check-dot"><?= $interval['eligible'] ? '&#10003;' : '!' ?></span>
            <span><?= e($interval['message']) ?></span>
        </div>

        <div class="profile-grid">
            <div class="side-stack">
                <div class="card profile-info-card">
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Nama</span>
                        <span class="profile-kv-value"><?= e($profile['nama']) ?></span>
                    </div>
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Golongan darah</span>
                        <span class="profile-kv-value"><?= e($profile['golongan_darah']) ?></span>
                    </div>
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Email</span>
                        <span class="profile-kv-value"><?= e($profile['email']) ?></span>
                    </div>
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Nomor telepon</span>
                        <span class="profile-kv-value"><?= e(format_phone($profile['no_telepon'])) ?></span>
                    </div>
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Jenis kelamin</span>
                        <span class="profile-kv-value"><?= $profile['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></span>
                    </div>
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Tanggal lahir</span>
                        <span class="profile-kv-value"><?= e(format_tanggal_id($profile['tanggal_lahir'], false)) ?></span>
                    </div>
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Kecamatan</span>
                        <span class="profile-kv-value"><?= e($profile['nama_kecamatan']) ?></span>
                    </div>
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Alamat</span>
                        <span class="profile-kv-value"><?= e($profile['alamat']) ?></span>
                    </div>
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Donor terakhir</span>
                        <span class="profile-kv-value"><?= $lastDonation ? e(format_tanggal_id($lastDonation, false)) : 'Belum pernah' ?></span>
                    </div>
                    <div class="profile-kv-row">
                        <span style="color: var(--text-muted);">Terdaftar sejak</span>
                        <span class="profile-kv-value"><?= e(format_tanggal_id($profile['tanggal_daftar'], false)) ?></span>
                    </div>
                    <div class="profile-kv-row" style="border-bottom: none;">
                        <span style="color: var(--text-muted);">Status</span>
                        <span class="profile-kv-value" style="color: var(--red);">
                            <?php if ($isStockAvailable && $interval['eligible']): ?>
                                Siap mendonor
                            <?php elseif (!$isStockAvailable): ?>
                                Stok tidak tersedia
                            <?php else: ?>
                                Masa jeda donor
                            <?php endif; ?>
                        </span>
                    </div>

                    <h2 style="font-size: 16px; font-weight: 800; margin: 18px 0 0 0;">Riwayat kesehatan</h2>
                    <div class="health-chips">
                        <?php if ($health): ?>
                            <span class="chip-outline">
                                <?= e($health['keterangan_kesehatan'] ?: ((int) $health['memiliki_riwayat_penyakit'] === 0 ? 'Tidak memiliki riwayat penyakit' : 'Memiliki riwayat penyakit')) ?>
                            </span>
                            <span class="chip-outline">
                                <?= strtolower((string) $health['konsumsi_obat']) === 'tidak' ? 'Tidak mengonsumsi obat' : 'Konsumsi obat: ' . e($health['konsumsi_obat']) ?>
                            </span>
                        <?php else: ?>
                            <span class="chip-outline">Belum ada catatan kesehatan</span>
                        <?php endif; ?>
                        <?php if (!empty($profile['tanggal_verifikasi'])): ?>
                            <span class="chip-outline is-red">
                                &#10003; Diverifikasi <?= e(format_tanggal_id($profile['tanggal_verifikasi'], true)) ?>
                            </span>
                        <?php else: ?>
                            <span class="chip-outline">
                                Menunggu verifikasi petugas
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card" style="padding: 22px 26px;">
                    <h2 style="font-size: 16px; font-weight: 800; margin: 0 0 12px 0;">Riwayat respons donor saya</h2>
                    <?php if (empty($responses)): ?>
                        <p class="section-sub" style="font-size: 13.5px;">Anda belum merespons permintaan darah apa pun. <a href="<?= e(url('permintaan-darah.php')) ?>" style="color: var(--red); font-weight: 700;">Lihat permintaan darah</a></p>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <?php foreach ($responses as $resp): ?>
                                <a href="<?= e(url('permintaan-darah.php?id=' . (int) $resp['id_permintaan'])) ?>" class="respon-item-card" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 0;">
                                    <div>
                                        <strong><?= e(format_blood_type($resp['nama_golongan'], $resp['rhesus'])) ?> &middot; <?= (int) $resp['jumlah_kantong'] ?> kantong</strong>
                                        <div style="font-size: 12.5px; color: var(--text-muted);">
                                            <?= e($resp['nama_fasilitas'] ?: $resp['nama_kecamatan']) ?> &middot; Pemohon: <?= e($resp['nama_pemesan']) ?>
                                        </div>
                                    </div>
                                    <span class="badge <?= $resp['status_respon'] === 'dikonfirmasi' ? 'badge-shape-solid' : ($resp['status_respon'] === 'menunggu' ? 'badge-shape-dot' : 'badge-shape-muted') ?>">
                                        <?= e(ucfirst($resp['status_respon'])) ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($myRequests)): ?>
                        <h3 style="font-size: 15px; font-weight: 800; margin: 22px 0 12px 0;">Permintaan darah yang saya buat</h3>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <?php foreach ($myRequests as $mr): ?>
                                <?php $mMeta = request_status_meta($mr['status_permintaan']); ?>
                                <a href="<?= e(url('permintaan-darah.php?id=' . (int) $mr['id'])) ?>" class="respon-item-card" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 0;">
                                    <div>
                                        <strong><?= e(format_blood_type($mr['nama_golongan'], $mr['rhesus'])) ?> &middot; <?= (int) $mr['jumlah_kantong'] ?> kantong</strong>
                                        <div style="font-size: 12.5px; color: var(--text-muted);">
                                            <?= e($mr['nama_fasilitas'] ?: $mr['nama_kecamatan']) ?> &middot; <?= (int) $mr['total_respon'] ?> respons
                                        </div>
                                    </div>
                                    <span class="badge <?= e($mMeta['class']) ?>"><?= e($mMeta['label']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="side-stack">
                <div class="donor-id-card">
                    <div class="donor-id-eyebrow">KARTU PENDONOR</div>
                    <div class="donor-id-main">
                        <span class="donor-id-blood-box"><?= e($profile['golongan_darah']) ?></span>
                        <div>
                            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800;"><?= e($profile['nama']) ?></div>
                            <div style="font-size: 13px; opacity: 0.9;">Kecamatan <?= e($profile['nama_kecamatan']) ?>, Kendari</div>
                        </div>
                    </div>

                    <div class="donor-id-bar">
                        <span>Stok darah</span>
                        <form method="post" action="<?= e(url('actions/toggle_stok.php')) ?>" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="stok" value="<?= $isStockAvailable ? 'tidak tersedia' : 'tersedia' ?>">
                            <button type="submit" class="badge <?= $isStockAvailable ? 'badge-shape-dot' : 'badge-shape-hollow' ?>" style="cursor: pointer;" title="Klik untuk mengubah status stok">
                                <?= $isStockAvailable ? 'Tersedia' : 'Tidak tersedia' ?>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card side-card">
                    <h3>Jadwal donasi</h3>
                    <?php if (empty($donations)): ?>
                        <p class="section-sub" style="font-size: 13px;">Belum ada jadwal donasi tercatat.</p>
                    <?php else: ?>
                        <?php foreach ($donations as $don): ?>
                            <?php
                            $ts = strtotime($don['tanggal_jadwal']);
                            $monthLabel = $ts ? indo_month_name((int) date('n', $ts), true) : '-';
                            $dayLabel = $ts ? date('j', $ts) : '-';
                            $dMeta = donation_status_meta($don['status_donasi']);
                            ?>
                            <div class="schedule-item">
                                <div class="date-box">
                                    <div class="date-box-month"><?= e($monthLabel) ?></div>
                                    <div class="date-box-day"><?= e($dayLabel) ?></div>
                                </div>
                                <div>
                                    <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800;">
                                        <a href="<?= e(url('permintaan-darah.php?id=' . (int) $don['id_permintaan'])) ?>">
                                            <?= e($don['nama_fasilitas'] ?: 'Fasilitas Kesehatan') ?>
                                        </a>
                                    </div>
                                    <div style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 6px;">
                                        <?= e($don['alamat_fasilitas'] ?: 'Kota Kendari') ?>
                                    </div>
                                    <span class="badge <?= e($dMeta['class']) ?>"><?= e($dMeta['label']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="card side-card" id="notifikasi">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h3 style="margin: 0;">Notifikasi</h3>
                        <?php if ($notifData['unread_count'] > 0): ?>
                            <span class="chip-outline is-red" style="padding: 3px 10px; font-size: 11.5px;"><?= (int) $notifData['unread_count'] ?> baru</span>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($notifData['items'])): ?>
                        <p class="section-sub" style="font-size: 13px;">Belum ada notifikasi.</p>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <?php foreach (array_slice($notifData['items'], 0, 5) as $notif): ?>
                                <div style="padding: 12px; border-radius: 10px; background: <?= $notif['status_baca'] === 'belum dibaca' ? 'var(--blush)' : '#FFFFFF' ?>; border: 1px solid var(--border);">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                        <a href="<?= e(url('permintaan-darah.php?id=' . (int) $notif['id_permintaan'])) ?>" style="font-size: 13.5px; font-weight: 800; display: flex; align-items: center; gap: 7px;">
                                            <?php if ($notif['status_baca'] === 'belum dibaca'): ?>
                                                <span style="width: 7px; height: 7px; border-radius: 50%; background: var(--red); display: inline-block; flex-shrink: 0;"></span>
                                            <?php endif; ?>
                                            <?= e($notif['judul']) ?>
                                        </a>
                                        <?php if ($notif['status_baca'] === 'belum dibaca'): ?>
                                            <form method="post" action="<?= e(url('actions/baca_notifikasi.php')) ?>" class="inline-form">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id_notifikasi" value="<?= (int) $notif['id'] ?>">
                                                <input type="hidden" name="redirect" value="<?= e(url('profil.php#notifikasi')) ?>">
                                                <button type="submit" class="link-btn-sm">Tandai dibaca</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                    <div style="font-size: 12.5px; color: var(--text-muted); margin-top: 4px;"><?= e($notif['pesan']) ?></div>
                                    <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 6px;"><?= e(format_tanggal_id($notif['tanggal_dibuat'], true, true)) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
