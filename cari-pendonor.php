<?php
/**
 * HALAMAN 4 — CARI PENDONOR (PDF hal 9)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/donor_service.php';

$pdo = getDB();
$pageTitle = 'Cari Pendonor';
$activePage = 'cari-pendonor';
$authUser = current_user($pdo);

$kecamatanList = fetch_kecamatan($pdo);
$golonganList = fetch_golongan_darah($pdo);

$filters = [
    'kecamatan' => isset($_GET['kecamatan']) && $_GET['kecamatan'] !== '' ? (int) $_GET['kecamatan'] : null,
    'golongan'  => isset($_GET['golongan']) && $_GET['golongan'] !== '' ? (int) $_GET['golongan'] : null,
    'stok'      => trim((string) ($_GET['stok'] ?? '')),
];
$page = max(1, (int) ($_GET['page'] ?? 1));

$searchResult = search_donors($pdo, $filters, $page, DONORS_PER_PAGE);
$donors = $searchResult['items'];
$totalDonors = $searchResult['total'];
$currentPage = $searchResult['page'];
$totalPages = $searchResult['total_pages'];

$buildPageUrl = static function (int $targetPage) use ($filters): string {
    $query = array_filter([
        'kecamatan' => $filters['kecamatan'],
        'golongan'  => $filters['golongan'],
        'stok'      => $filters['stok'],
        'page'      => $targetPage,
    ], static fn ($v) => $v !== null && $v !== '');
    return url('cari-pendonor.php' . (!empty($query) ? '?' . http_build_query($query) : ''));
};

require __DIR__ . '/includes/header.php';
?>

<section class="page-red-header has-search-overlap">
    <div class="container">
        <span class="eyebrow-pill-white">DIREKTORI PENDONOR</span>
        <h1 class="page-red-title">Cari pendonor</h1>
        <p class="page-red-subtitle">Temukan pendonor yang cocok di sekitar Anda.</p>
    </div>
</section>

<div class="container floating-filter-wrap">
    <form method="get" action="<?= e(url('cari-pendonor.php')) ?>" class="card filter-bar-card">
        <div class="form-group">
            <label for="kecamatan" class="form-label">Kecamatan</label>
            <select id="kecamatan" name="kecamatan" class="form-control">
                <option value="">Semua kecamatan</option>
                <?php foreach ($kecamatanList as $kec): ?>
                    <option value="<?= (int) $kec['id'] ?>" <?= (int) $kec['id'] === $filters['kecamatan'] ? 'selected' : '' ?>>
                        <?= e($kec['nama_kecamatan']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="golongan" class="form-label">Golongan darah</label>
            <select id="golongan" name="golongan" class="form-control">
                <option value="">Semua</option>
                <?php foreach ($golonganList as $gol): ?>
                    <option value="<?= (int) $gol['id'] ?>" <?= (int) $gol['id'] === $filters['golongan'] ? 'selected' : '' ?>>
                        <?= e($gol['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="stok" class="form-label">Ketersediaan</label>
            <select id="stok" name="stok" class="form-control">
                <option value="" <?= $filters['stok'] === '' ? 'selected' : '' ?>>Semua</option>
                <option value="tersedia" <?= $filters['stok'] === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                <option value="tidak tersedia" <?= $filters['stok'] === 'tidak tersedia' ? 'selected' : '' ?>>Tidak tersedia</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Cari</button>
    </form>
</div>

<section class="page-section" style="padding-top: 8px;">
    <div class="container">
        <div class="results-meta-row">
            <span class="results-count">Hasil pencarian &middot; <?= (int) $totalDonors ?> pendonor</span>
            <?php if (!$authUser): ?>
                <span class="lock-hint-pill">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Nomor lengkap tampil setelah <a href="<?= e(url('login.php?redirect=cari-pendonor.php')) ?>">masuk</a>
                </span>
            <?php else: ?>
                <span class="lock-hint-pill">Halaman <?= (int) $currentPage ?> dari <?= (int) $totalPages ?></span>
            <?php endif; ?>
        </div>

        <?php if (empty($donors)): ?>
            <div class="card" style="padding: 36px; text-align: center;">
                <p style="margin: 0 0 14px; font-weight: 700;">Belum ada pendonor yang sesuai dengan filter pencarian Anda.</p>
                <a href="<?= e(url('cari-pendonor.php')) ?>" class="btn btn-outline-red btn-sm">Reset Filter</a>
            </div>
        <?php else: ?>
            <div class="donor-grid">
                <?php foreach ($donors as $donor): ?>
                    <?php
                    $isAvailable = $donor['stok'] === 'tersedia';
                    $bloodLabel = format_blood_type($donor['nama_golongan'], $donor['rhesus']);
                    $phoneShown = $authUser ? format_phone($donor['no_telepon']) : mask_phone($donor['no_telepon']);
                    $locText = 'Kecamatan ' . $donor['nama_kecamatan'] . ', Kendari';
                    ?>
                    <div class="card donor-card">
                        <div class="donor-card-left">
                            <span class="blood-square <?= $isAvailable ? '' : 'is-muted' ?>"><?= e($bloodLabel) ?></span>
                            <div>
                                <div class="donor-name"><?= e($donor['nama']) ?></div>
                                <div class="donor-loc"><?= e($locText) ?></div>
                                <div class="donor-phone"><?= e($phoneShown) ?></div>
                            </div>
                        </div>

                        <div class="donor-card-right">
                            <span class="badge <?= $isAvailable ? 'badge-shape-dot' : 'badge-shape-hollow' ?>">
                                <?= $isAvailable ? 'Tersedia' : 'Tidak tersedia' ?>
                            </span>

                            <?php if (!$isAvailable): ?>
                                <button type="button" class="btn btn-sm btn-disabled" disabled>Hubungi</button>
                            <?php elseif ($authUser): ?>
                                <button type="button"
                                        class="btn btn-outline-red btn-sm"
                                        data-contact-donor
                                        data-name="<?= e($donor['nama']) ?>"
                                        data-blood="<?= e($bloodLabel) ?>"
                                        data-location="<?= e($locText) ?>"
                                        data-phone-display="<?= e($phoneShown) ?>"
                                        data-phone-raw="<?= e($donor['no_telepon']) ?>">
                                    Hubungi
                                </button>
                            <?php else: ?>
                                <a href="<?= e(url('login.php?redirect=cari-pendonor.php')) ?>" class="btn btn-outline-red btn-sm">Hubungi</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($totalPages > 1): ?>
            <div class="pagination-bar" aria-label="Navigasi halaman">
                <?php if ($currentPage > 1): ?>
                    <a href="<?= e($buildPageUrl($currentPage - 1)) ?>" class="page-btn">&larr; Sebelumnya</a>
                <?php endif; ?>

                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a href="<?= e($buildPageUrl($p)) ?>" class="page-btn <?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= e($buildPageUrl($currentPage + 1)) ?>" class="page-btn">Halaman berikutnya &rarr;</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="card" style="padding: 20px 26px; margin-top: 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <div>
                <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 15.5px;">Tidak menemukan golongan darah yang dicari?</div>
                <div style="font-size: 13.5px; color: var(--text-muted);">Buat permintaan, pendonor dengan golongan darah yang sama akan menerima notifikasi.</div>
            </div>
            <a href="<?= e(url('buat-permintaan.php')) ?>" class="btn btn-primary btn-sm">Buat permintaan darah</a>
        </div>
    </div>
</section>

<?php if ($authUser): ?>
<div class="modal-backdrop" id="contactDonorModal" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-header">
            <h3 id="modalTitle">Hubungi Pendonor</h3>
            <button type="button" class="alert-close" style="color: var(--text-muted);" data-close-modal aria-label="Tutup">&times;</button>
        </div>
        <div style="font-size: 14px; display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px;">
            <div><strong>Nama:</strong> <span id="modalDonorName"></span> (<span id="modalDonorBlood" style="color: var(--red); font-weight: 800;"></span>)</div>
            <div><strong>Lokasi:</strong> <span id="modalDonorLocation"></span></div>
            <div><strong>Nomor Telepon:</strong> <span id="modalDonorPhone" style="font-weight: 800;"></span></div>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="#" id="modalCallLink" class="btn btn-primary btn-sm">Telepon Langsung</a>
            <a href="#" id="modalWaLink" target="_blank" rel="noopener noreferrer" class="btn btn-outline-red btn-sm">Hubungi via WhatsApp</a>
            <a href="<?= e(url('buat-permintaan.php')) ?>" class="btn btn-outline btn-sm">Buat Permintaan</a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
