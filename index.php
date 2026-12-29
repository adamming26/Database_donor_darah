<?php
/**
 * HALAMAN 1 — BERANDA (Desain 1440px Merah-Putih + Foto Nyata, PDF hal 1–3)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/request_service.php';

$pdo = getDB();
sync_expired_requests($pdo);

$pageTitle = 'Beranda';
$activePage = 'beranda';
$authUser = current_user($pdo);

$kecamatanList = fetch_kecamatan($pdo);
$golonganList = fetch_golongan_darah($pdo);
$stats = get_home_stats($pdo);
$waitingRequests = get_waiting_requests($pdo, 3);

// Data kalender & permintaan terdekat dari database
$nearestReq = $waitingRequests[0] ?? null;
$calYear = $nearestReq ? (int) date('Y', strtotime($nearestReq['tanggal_dibutuhkan'])) : (int) date('Y');
$calMonth = $nearestReq ? (int) date('n', strtotime($nearestReq['tanggal_dibutuhkan'])) : (int) date('n');

$stmtDates = $pdo->prepare("
    SELECT DISTINCT DAY(tanggal_dibutuhkan) AS d
    FROM permintaan_darah
    WHERE YEAR(tanggal_dibutuhkan) = :y
      AND MONTH(tanggal_dibutuhkan) = :m
      AND status_permintaan IN ('menunggu pendonor', 'pendonor ditemukan')
");
$stmtDates->execute([':y' => $calYear, ':m' => $calMonth]);
$highlightDays = array_map('intval', $stmtDates->fetchAll(PDO::FETCH_COLUMN));

$firstDayTs = mktime(0, 0, 0, $calMonth, 1, $calYear);
$daysInMonth = (int) date('t', $firstDayTs);
$startWeekday = (int) date('N', $firstDayTs); // 1 (Senin) - 7 (Minggu)

require __DIR__ . '/includes/header.php';
?>

<!-- HERO MERAH SOLID + FOTO NYATA -->
<section class="hero-red-block">
    <div class="container">
        <div class="hero-grid">
            <div>
                <span class="eyebrow-pill-white">KOTA KENDARI &middot; SULAWESI TENGGARA</span>
                <h1 class="hero-title-lg">Satu Kantong,<br>Satu Nyawa</h1>
                <p class="hero-desc-white">
                    Temukan pendonor darah terdekat, saat dibutuhkan. Terhubung dengan 11 kecamatan dan puluhan fasilitas kesehatan di Kota Kendari.
                </p>
                <div class="hero-cta-group">
                    <a href="<?= e(url('cari-pendonor.php')) ?>" class="btn btn-white">Cari pendonor</a>
                    <a href="<?= e(url('buat-permintaan.php')) ?>" class="btn btn-hero-outline">Buat permintaan</a>
                </div>
            </div>

            <div class="hero-photo-frame">
                <img src="<?= e(url('assets/images/hero-donor.jpg')) ?>" alt="Pendonor darah tersenyum bersama petugas medis di ruang donor">
            </div>
        </div>
    </div>
</section>

<!-- BAR PENCARIAN MENGAMBANG -->
<div class="container floating-search-wrap">
    <form action="<?= e(url('cari-pendonor.php')) ?>" method="get" class="floating-search-card">
        <div class="form-group">
            <label for="hero-kecamatan" class="form-label">Kecamatan</label>
            <select name="kecamatan" id="hero-kecamatan" class="form-control">
                <option value="">Semua kecamatan</option>
                <?php foreach ($kecamatanList as $kec): ?>
                    <option value="<?= (int) $kec['id'] ?>"><?= e($kec['nama_kecamatan']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="hero-golongan" class="form-label">Golongan darah</label>
            <select name="golongan" id="hero-golongan" class="form-control">
                <option value="">Semua</option>
                <?php foreach ($golonganList as $gol): ?>
                    <option value="<?= (int) $gol['id'] ?>"><?= e($gol['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="hero-tanggal" class="form-label">Tanggal dibutuhkan</label>
            <input type="date" id="hero-tanggal" name="tanggal" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Cari pendonor</button>
    </form>
</div>

<!-- LAYANAN UTAMA (4 FOTO NYATA) -->
<section class="home-block">
    <div class="container">
        <div class="section-header-row">
            <h2 class="section-heading">Layanan Utama</h2>
            <a href="<?= e(url('cari-pendonor.php')) ?>" class="section-link-red">Lihat semua &rarr;</a>
        </div>

        <div class="services-grid-4">
            <a href="<?= e(url('cari-pendonor.php')) ?>" class="service-card">
                <img src="<?= e(url('assets/images/layanan-cari.jpg')) ?>" alt="Petugas medis berbincang dengan pendonor" class="service-card-photo">
                <div class="service-card-body">
                    <h3>Cari Pendonor</h3>
                    <p>Temukan pendonor berdasarkan golongan darah, kecamatan, dan ketersediaan.</p>
                </div>
            </a>

            <a href="<?= e(url('permintaan-darah.php')) ?>" class="service-card">
                <img src="<?= e(url('assets/images/layanan-permintaan.jpg')) ?>" alt="Ruang rawat fasilitas kesehatan di Kota Kendari" class="service-card-photo">
                <div class="service-card-body">
                    <h3>Permintaan Darah</h3>
                    <p>Pantau kebutuhan darah di fasilitas kesehatan dan statusnya.</p>
                </div>
            </a>

            <a href="<?= e(url($authUser ? 'profil.php' : 'daftar-pendonor.php')) ?>" class="service-card">
                <img src="<?= e(url('assets/images/layanan-daftar.jpg')) ?>" alt="Calon pendonor mengisi formulir kesehatan" class="service-card-photo">
                <div class="service-card-body">
                    <h3>Jadi Pendonor</h3>
                    <p>Daftar sekali, dihubungi hanya saat golongan darah Anda dibutuhkan.</p>
                </div>
            </a>

            <a href="<?= e(url($authUser ? 'profil.php' : 'permintaan-darah.php')) ?>" class="service-card">
                <img src="<?= e(url('assets/images/layanan-jadwal.jpg')) ?>" alt="Proses donor darah di kursi donor bersama perawat" class="service-card-photo">
                <div class="service-card-body">
                    <h3>Jadwal Donor</h3>
                    <p>Donasi dijadwalkan di fasilitas kesehatan dan bisa dipantau sampai selesai.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- MENGAPA DONOR DARAH KENDARI + 3 LANGKAH -->
<section class="why-band">
    <div class="container">
        <div class="why-eyebrow">MENGAPA DONOR DARAH KENDARI</div>
        <h2 class="section-heading">Cepat, terpercaya, dan dekat dengan Anda</h2>

        <div class="why-grid-4">
            <div class="why-item">
                <span class="why-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </span>
                <div>
                    <h4>Pendonor terverifikasi</h4>
                    <p>Riwayat kesehatan dinilai petugas sebelum donor.</p>
                </div>
            </div>

            <div class="why-item">
                <span class="why-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </span>
                <div>
                    <h4>Notifikasi cepat</h4>
                    <p>Pendonor yang cocok langsung diberi tahu.</p>
                </div>
            </div>

            <div class="why-item">
                <span class="why-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </span>
                <div>
                    <h4>11 kecamatan</h4>
                    <p>Menjangkau seluruh Kota Kendari.</p>
                </div>
            </div>

            <div class="why-item">
                <span class="why-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <div>
                    <h4>Data terlindungi</h4>
                    <p>Nomor lengkap hanya tampil bagi pengguna yang masuk.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-block" style="padding-top: 32px;">
    <div class="container">
        <div class="steps-grid-3">
            <div class="card step-card-clean">
                <span class="step-icon-blush" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
                </span>
                <h3>1. BUAT PERMINTAAN</h3>
                <p>Isi golongan darah, jumlah kantong, fasilitas kesehatan, dan tanggal dibutuhkan.</p>
            </div>

            <div class="card step-card-clean">
                <span class="step-icon-blush" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </span>
                <h3>2. PENDONOR MERESPONS</h3>
                <p>Pendonor yang cocok mendapat notifikasi, lalu mengonfirmasi kesediaannya.</p>
            </div>

            <div class="card step-card-clean">
                <span class="step-icon-blush" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <h3>3. DONOR TERJADWAL</h3>
                <p>Donasi dijadwalkan di fasilitas kesehatan, statusnya bisa dipantau sampai selesai.</p>
            </div>
        </div>
        <p class="steps-caption">Bagaimana cara kerjanya: tiga langkah sederhana dari permintaan sampai donor selesai.</p>
    </div>
</section>

<!-- TENTANG KAMI + STATISTIK DATABASE + FOTO NYATA -->
<section class="home-block">
    <div class="container">
        <div class="card about-card">
            <div>
                <div class="why-eyebrow">TENTANG KAMI</div>
                <h2 class="about-title">Satu kantong darah bisa menyelamatkan nyawa.</h2>
                <p class="section-sub">
                    Hubungkan pasien dan pendonor di 11 kecamatan Kota Kendari. Cari berdasarkan golongan darah dan lokasi, atau daftarkan diri untuk membantu sesama.
                </p>

                <div class="about-stats-grid">
                    <div class="about-stat-box">
                        <div class="about-stat-num"><?= (int) $stats['total_pendonor'] ?></div>
                        <div class="about-stat-label">Pendonor terdaftar</div>
                    </div>
                    <div class="about-stat-box">
                        <div class="about-stat-num"><?= (int) $stats['permintaan_menunggu'] ?></div>
                        <div class="about-stat-label">Permintaan menunggu pendonor</div>
                    </div>
                    <div class="about-stat-box">
                        <div class="about-stat-num"><?= (int) $stats['total_kecamatan'] ?></div>
                        <div class="about-stat-label">Kecamatan terjangkau</div>
                    </div>
                    <div class="about-stat-box">
                        <div class="about-stat-num"><?= (int) $stats['total_fasilitas'] ?></div>
                        <div class="about-stat-label">Fasilitas kesehatan mitra</div>
                    </div>
                </div>
            </div>

            <img src="<?= e(url('assets/images/tentang-kami.jpg')) ?>" alt="Pendonor di kursi donor bersama unit pengambilan kantong darah" class="about-photo">
        </div>
    </div>
</section>

<!-- PERMINTAAN YANG BUTUH BANTUAN -->
<section class="home-block">
    <div class="container">
        <div class="section-header-row">
            <div>
                <h2 class="section-heading">Permintaan yang butuh bantuan</h2>
                <p class="section-sub">Pasien yang masih menunggu pendonor.</p>
            </div>
            <a href="<?= e(url('permintaan-darah.php?status=menunggu+pendonor')) ?>" class="section-link-red">Lihat semua permintaan &rarr;</a>
        </div>

        <?php if (empty($waitingRequests)): ?>
            <div class="card" style="padding: 28px; text-align: center; color: var(--text-muted);">
                Saat ini belum ada permintaan darah yang berstatus menunggu pendonor.
            </div>
        <?php else: ?>
            <div class="waiting-grid-3">
                <?php foreach ($waitingRequests as $req): ?>
                    <?php
                    $bloodLabel = format_blood_type($req['nama_golongan'], $req['rhesus']);
                    $meta = request_status_meta($req['status_permintaan']);
                    ?>
                    <div class="waiting-photo-card">
                        <div class="waiting-card-body">
                            <div class="waiting-card-top">
                                <span class="blood-pill-sm"><?= e($bloodLabel) ?></span>
                                <span class="badge <?= e($meta['class']) ?>"><?= e($meta['label']) ?></span>
                            </div>
                            <div class="waiting-card-title">
                                <?= (int) $req['jumlah_kantong'] ?> kantong &middot; <?= e($req['nama_fasilitas'] ?: 'Fasilitas Kesehatan') ?>
                            </div>
                            <div class="waiting-card-meta">
                                <?= e($req['nama_kecamatan']) ?> &middot; dibutuhkan <?= e(format_tanggal_id($req['tanggal_dibutuhkan'], true)) ?>
                            </div>
                            <p class="waiting-card-desc"><?= e($req['deskripsi']) ?></p>
                            <a href="<?= e(url('permintaan-darah.php?id=' . (int) $req['id'])) ?>" class="btn btn-primary btn-sm btn-full">Bantu sekarang &raquo;</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CARI BERDASARKAN GOLONGAN DARAH + KALENDER PERMINTAAN -->
<section class="home-block">
    <div class="container">
        <div class="blood-calendar-grid">
            <div class="card blood-tiles-card">
                <h2 class="section-heading" style="font-size: 22px;">Cari berdasarkan golongan darah</h2>
                <p class="section-sub">Pilih golongan darah untuk langsung melihat pendonor yang tersedia.</p>

                <div class="blood-tiles-grid">
                    <?php foreach ($golonganList as $gol): ?>
                        <a href="<?= e(url('cari-pendonor.php?golongan=' . (int) $gol['id'] . '&stok=tersedia')) ?>" class="blood-tile-pill">
                            <?= e($gol['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card calendar-widget-card">
                <div class="nearest-box">
                    <div class="nearest-eyebrow">PERMINTAAN TERDEKAT</div>
                    <?php if ($nearestReq): ?>
                        <div class="nearest-title">
                            <?= e(format_blood_type($nearestReq['nama_golongan'], $nearestReq['rhesus'])) ?> &middot; <?= e(format_tanggal_id($nearestReq['tanggal_dibutuhkan'], true)) ?>
                        </div>
                        <div class="nearest-sub"><?= e($nearestReq['nama_fasilitas'] ?: 'Kota Kendari') ?></div>
                    <?php else: ?>
                        <div class="nearest-title">Belum ada permintaan aktif</div>
                        <div class="nearest-sub">Kota Kendari</div>
                    <?php endif; ?>
                </div>

                <div class="cal-header">
                    <span>&lsaquo;</span>
                    <span><?= e(indo_month_name($calMonth, false) . ' ' . $calYear) ?></span>
                    <span>&rsaquo;</span>
                </div>

                <div class="cal-grid">
                    <div class="cal-dow">SEN</div>
                    <div class="cal-dow">SEL</div>
                    <div class="cal-dow">RAB</div>
                    <div class="cal-dow">KAM</div>
                    <div class="cal-dow">JUM</div>
                    <div class="cal-dow">SAB</div>
                    <div class="cal-dow">MIN</div>

                    <?php for ($blank = 1; $blank < $startWeekday; $blank++): ?>
                        <span></span>
                    <?php endfor; ?>

                    <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
                        <?php $isHit = in_array($d, $highlightDays, true); ?>
                        <span class="cal-day <?= $isHit ? 'is-highlight' : '' ?>"><?= $d ?></span>
                    <?php endfor; ?>
                </div>

                <div class="cal-legend">
                    <span class="cal-legend-dot"></span>
                    <span>Tanggal darah dibutuhkan</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- AYO BERGABUNG BANNER -->
<section class="home-block">
    <div class="container">
        <div class="cta-red-banner">
            <div>
                <div style="font-size: 11px; font-weight: 800; letter-spacing: 0.08em; opacity: 0.9; text-transform: uppercase;">AYO BERGABUNG</div>
                <h2>Daftar jadi pendonor</h2>
                <p>Daftarkan golongan darah dan riwayat kesehatan Anda. Kami hanya menghubungi saat ada permintaan yang cocok.</p>
            </div>
            <?php if ($authUser): ?>
                <a href="<?= e(url('profil.php')) ?>" class="btn btn-white">LIHAT PROFIL &raquo;</a>
            <?php else: ?>
                <a href="<?= e(url('daftar-pendonor.php')) ?>" class="btn btn-white">REGISTRASI &raquo;</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- SYARAT UMUM PENDONOR -->
<section class="home-block" style="padding-bottom: 64px;">
    <div class="container">
        <div class="card syarat-card-wrap">
            <h2 class="section-heading" style="font-size: 20px;">Syarat umum pendonor</h2>
            <p class="section-sub">Pemeriksaan akhir tetap dilakukan petugas di fasilitas kesehatan.</p>

            <div class="syarat-grid-4">
                <div class="syarat-pill-box">
                    <span class="syarat-check">&#10003;</span>
                    <span>Usia 17&ndash;65 tahun</span>
                </div>
                <div class="syarat-pill-box">
                    <span class="syarat-check">&#10003;</span>
                    <span>Berat badan minimal 45 kg</span>
                </div>
                <div class="syarat-pill-box">
                    <span class="syarat-check">&#10003;</span>
                    <span>Jeda donor minimal 2 bulan</span>
                </div>
                <div class="syarat-pill-box">
                    <span class="syarat-check">&#10003;</span>
                    <span>Sehat dan tidak sedang sakit</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
