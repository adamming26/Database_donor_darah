<?php
/**
 * HALAMAN 5 — PERMINTAAN DARAH + DETAIL STATUS (PDF hal 5)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/request_service.php';

$pdo = getDB();
sync_expired_requests($pdo);

$pageTitle = 'Permintaan Darah';
$activePage = 'permintaan-darah';
$authUser = current_user($pdo);

$statusFilter = trim((string) ($_GET['status'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$selectedId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$listResult = list_blood_requests($pdo, $statusFilter, $page, REQUESTS_PER_PAGE);
$requests = $listResult['items'];
$currentPage = $listResult['page'];
$totalPages = $listResult['total_pages'];

if ($selectedId <= 0 && !empty($requests)) {
    $selectedId = (int) $requests[0]['id'];
}

$detail = $selectedId > 0 ? get_blood_request_detail($pdo, $selectedId) : null;

$filterTabs = [
    ''                   => 'Semua',
    'menunggu pendonor'  => 'Menunggu pendonor',
    'pendonor ditemukan' => 'Pendonor ditemukan',
    'terpenuhi'          => 'Terpenuhi',
    'dibatalkan'         => 'Dibatalkan',
    'kadaluwarsa'        => 'Kadaluwarsa',
];

$buildReqUrl = static function (array $extra = []) use ($statusFilter, $currentPage): string {
    $params = array_merge([
        'status' => $statusFilter,
        'page'   => $currentPage,
    ], $extra);
    $params = array_filter($params, static fn ($v) => $v !== '' && $v !== null && $v !== 0);
    return url('permintaan-darah.php' . (!empty($params) ? '?' . http_build_query($params) : ''));
};

require __DIR__ . '/includes/header.php';
?>

<section class="page-red-header">
    <div class="container">
        <div class="page-red-header-flex">
            <div>
                <span class="eyebrow-pill-white">KEBUTUHAN DARAH</span>
                <h1 class="page-red-title">Permintaan darah</h1>
                <p class="page-red-subtitle">Pantau kebutuhan darah di Kota Kendari dan statusnya.</p>
            </div>
            <a href="<?= e(url('buat-permintaan.php')) ?>" class="btn btn-white">+ Buat permintaan</a>
        </div>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <div class="filter-pills" role="tablist" aria-label="Filter status permintaan">
            <?php foreach ($filterTabs as $val => $label): ?>
                <a href="<?= e(url('permintaan-darah.php' . ($val !== '' ? '?status=' . urlencode($val) : ''))) ?>"
                   class="filter-pill <?= $statusFilter === $val ? 'active' : '' ?>">
                    <?= e($label) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($requests) && !$detail): ?>
            <div class="card" style="padding: 36px; text-align: center;">
                <p style="margin: 0 0 14px; font-weight: 700;">Belum ada permintaan darah untuk filter status ini.</p>
                <a href="<?= e(url('permintaan-darah.php')) ?>" class="btn btn-outline-red btn-sm">Lihat Semua Permintaan</a>
            </div>
        <?php else: ?>
            <div class="requests-layout">
                <div>
                    <div class="request-list">
                        <?php foreach ($requests as $item): ?>
                            <?php
                            $bloodLabel = format_blood_type($item['nama_golongan'], $item['rhesus']);
                            $meta = request_status_meta($item['status_permintaan']);
                            $isSelected = $detail && (int) $detail['request']['id'] === (int) $item['id'];
                            ?>
                            <a href="<?= e($buildReqUrl(['id' => (int) $item['id']])) ?>"
                               class="request-item-card <?= $isSelected ? 'is-selected' : '' ?>">
                                <div class="request-item-left">
                                    <span class="blood-square"><?= e($bloodLabel) ?></span>
                                    <div>
                                        <div class="request-item-title">
                                            <?= (int) $item['jumlah_kantong'] ?> kantong (<?= (int) $item['kantong_selesai'] ?>/<?= (int) $item['jumlah_kantong'] ?> selesai) &middot; <?= e($item['nama_fasilitas'] ?: 'Fasilitas Kesehatan') ?>
                                        </div>
                                        <div class="request-item-sub">
                                            Kecamatan <?= e($item['nama_kecamatan']) ?> &middot; dibutuhkan <?= e(format_tanggal_id($item['tanggal_dibutuhkan'], true)) ?>
                                        </div>
                                        <div class="request-item-sub">
                                            Pemohon: <?= e($item['nama_pemesan']) ?>
                                            <?php if ((int) $item['total_respon'] > 0): ?>
                                                &middot; <?= (int) $item['total_respon'] ?> respons
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge <?= e($meta['class']) ?>"><?= e($meta['label']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="pagination-bar" style="margin-bottom: 0;">
                            <?php if ($currentPage > 1): ?>
                                <a href="<?= e($buildReqUrl(['page' => $currentPage - 1, 'id' => 0])) ?>" class="page-btn">&larr;</a>
                            <?php endif; ?>
                            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                <a href="<?= e($buildReqUrl(['page' => $p, 'id' => 0])) ?>" class="page-btn <?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
                            <?php endfor; ?>
                            <?php if ($currentPage < $totalPages): ?>
                                <a href="<?= e($buildReqUrl(['page' => $currentPage + 1, 'id' => 0])) ?>" class="page-btn">&rarr;</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($detail): ?>
                    <?php
                    $req = $detail['request'];
                    $history = $detail['history'];
                    $responses = $detail['responses'];
                    $reqBlood = format_blood_type($req['nama_golongan'], $req['rhesus']);
                    $reqStatusMeta = request_status_meta($req['status_permintaan']);

                    $confirmedResponses = array_values(array_filter($responses, static fn ($r) => $r['status_respon'] === 'dikonfirmasi'));
                    $activeResponses = array_values(array_filter($responses, static fn ($r) => $r['status_respon'] !== 'dibatalkan'));
                    $scheduledDonation = null;
                    foreach ($responses as $resp) {
                        if (!empty($resp['id_donasi'])) {
                            $scheduledDonation = $resp;
                            break;
                        }
                    }

                    $isRequester = $authUser && (int) $authUser['id'] === (int) $req['id_pengguna'];
                    $userDonorResponse = null;
                    if ($authUser && !empty($authUser['id_pendonor'])) {
                        foreach ($responses as $resp) {
                            if ((int) $resp['id_pendonor'] === (int) $authUser['id_pendonor']) {
                                $userDonorResponse = $resp;
                                break;
                            }
                        }
                    }
                    $canAcceptResponses = in_array($req['status_permintaan'], ['menunggu pendonor', 'pendonor ditemukan'], true);
                    ?>
                    <aside class="card detail-panel" aria-label="Detail permintaan darah">
                        <div class="detail-eyebrow">DETAIL PERMINTAAN</div>

                        <div class="detail-panel-head">
                            <span class="blood-square"><?= e($reqBlood) ?></span>
                            <div>
                                <h2 class="detail-title">
                                    <?= (int) $req['jumlah_kantong'] ?> kantong &middot; <?= e($req['nama_fasilitas'] ?: 'Fasilitas Kesehatan') ?>
                                </h2>
                                <span class="badge <?= e($reqStatusMeta['class']) ?>"><?= e($reqStatusMeta['label']) ?></span>
                            </div>
                        </div>

                        <div class="detail-summary-box">
                            <div class="detail-row">
                                <span class="detail-row-label">Pemohon</span>
                                <span class="detail-row-val"><?= e($req['nama_pemesan']) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-row-label">Progres kantong</span>
                                <span class="detail-row-val">
                                    <?= (int) ($req['kantong_selesai'] ?? 0) ?> selesai, <?= (int) ($req['kantong_terisi'] ?? 0) ?> terisi dari <?= (int) $req['jumlah_kantong'] ?> dibutuhkan
                                </span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-row-label">Alamat</span>
                                <span class="detail-row-val"><?= e($req['alamat_fasilitas'] ?: 'Kecamatan ' . $req['nama_kecamatan']) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-row-label">Telepon</span>
                                <span class="detail-row-val">
                                    <?php if (!empty($req['telepon_fasilitas'])): ?>
                                        <?= e(format_phone($req['telepon_fasilitas'])) ?>
                                    <?php elseif ($authUser): ?>
                                        <?= e(format_phone($req['telepon_pemohon'])) ?>
                                    <?php else: ?>
                                        <?= e(mask_phone($req['telepon_pemohon'])) ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-row-label">Dibutuhkan</span>
                                <span class="detail-row-val"><?= e(format_tanggal_id($req['tanggal_dibutuhkan'], false)) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-row-label">Keterangan</span>
                                <span class="detail-row-val"><?= e($req['deskripsi'] ?: '-') ?></span>
                            </div>
                        </div>

                        <h3 class="timeline-title">Perkembangan status</h3>
                        <ul class="timeline-list">
                            <?php if (empty($history)): ?>
                                <li class="timeline-item">
                                    <span class="timeline-marker">&#10003;</span>
                                    <div class="timeline-item-title">Permintaan dibuat</div>
                                    <div class="timeline-item-meta"><?= e(format_tanggal_id($req['tanggal_dibuat'], true, true)) ?></div>
                                </li>
                            <?php else: ?>
                                <?php foreach ($history as $h): ?>
                                    <?php
                                    $titleText = match ($h['status_baru']) {
                                        'menunggu pendonor'  => 'Permintaan dibuat',
                                        'pendonor ditemukan' => 'Pendonor ditemukan',
                                        'terpenuhi'          => 'Permintaan terpenuhi',
                                        'dibatalkan'         => 'Permintaan dibatalkan',
                                        'kadaluwarsa'        => 'Permintaan kedaluwarsa',
                                        default              => ucfirst($h['status_baru']),
                                    };
                                    ?>
                                    <li class="timeline-item">
                                        <span class="timeline-marker">&#10003;</span>
                                        <div class="timeline-item-title"><?= e($titleText) ?></div>
                                        <div class="timeline-item-meta"><?= e(format_tanggal_id($h['waktu_perubahan'], true, true)) ?></div>
                                        <div class="timeline-item-meta"><?= e($h['keterangan']) ?></div>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php if ($scheduledDonation): ?>
                                <?php $isActiveStep = $scheduledDonation['status_donasi'] === 'terjadwal'; ?>
                                <li class="timeline-item <?= $isActiveStep ? 'is-active' : '' ?>">
                                    <span class="timeline-marker"><?= $isActiveStep ? '' : '&#10003;' ?></span>
                                    <div class="timeline-item-title">Donasi <?= e($scheduledDonation['status_donasi']) ?></div>
                                    <div class="timeline-item-meta">
                                        <?= e(format_tanggal_id($scheduledDonation['tanggal_jadwal'], true)) ?> &middot; <?= e($req['nama_fasilitas'] ?: '') ?>
                                    </div>
                                    <div class="timeline-item-meta">Datang sesuai jadwal ke fasilitas kesehatan.</div>
                                </li>
                            <?php endif; ?>

                            <?php if (!in_array($req['status_permintaan'], ['terpenuhi', 'dibatalkan', 'kadaluwarsa'], true)): ?>
                                <li class="timeline-item is-pending">
                                    <span class="timeline-marker"></span>
                                    <div class="timeline-item-title" style="color: var(--text-muted);">Permintaan terpenuhi</div>
                                    <div class="timeline-item-meta">Menunggu donasi selesai</div>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <?php if (!empty($confirmedResponses)): ?>
                            <div class="respon-box-blush">
                                <strong style="color: var(--red);">&#10003; <?= count($confirmedResponses) ?> pendonor dikonfirmasi.</strong><br>
                                <span style="font-style: italic;">&ldquo;<?= e($confirmedResponses[0]['pesan']) ?>&rdquo;</span>
                            </div>
                        <?php elseif (!empty($activeResponses)): ?>
                            <div class="respon-box-blush">
                                <strong style="color: var(--red);"><?= count($activeResponses) ?> pendonor telah merespons.</strong> Menunggu konfirmasi pemohon.
                            </div>
                        <?php endif; ?>

                        <!-- Aksi Interaktif berdasarkan Peran & Kesamaan Golongan Darah -->
                        <div class="detail-action-box">
                            <?php if (!$authUser): ?>
                                <?php if ($canAcceptResponses): ?>
                                    <a href="<?= e(url('login.php?redirect=' . urlencode('permintaan-darah.php?id=' . (int) $req['id']))) ?>" class="btn btn-primary btn-full btn-sm">
                                        Masuk untuk Merespons Permintaan
                                    </a>
                                <?php else: ?>
                                    <p class="section-sub" style="font-size: 13px;">Permintaan berstatus <?= e(strtolower($reqStatusMeta['label'])) ?> tidak menerima respons baru.</p>
                                <?php endif; ?>
                            <?php elseif ($isRequester): ?>
                                <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 800; margin-bottom: 8px;">Kelola Respons Pendonor (<?= count($responses) ?>)</div>
                                <?php if (empty($responses)): ?>
                                    <p class="section-sub" style="font-size: 13px; margin-bottom: 12px;">Belum ada pendonor yang merespons permintaan ini.</p>
                                <?php else: ?>
                                    <?php foreach ($responses as $resp): ?>
                                        <div class="respon-item-card">
                                            <div style="display: flex; justify-content: space-between; gap: 8px; align-items: center;">
                                                <strong><?= e($resp['nama_pendonor']) ?> (<?= e(format_blood_type($resp['nama_golongan'], $resp['rhesus'])) ?>)</strong>
                                                <span class="badge <?= $resp['status_respon'] === 'dikonfirmasi' ? 'badge-shape-solid' : ($resp['status_respon'] === 'menunggu' ? 'badge-shape-dot' : 'badge-shape-muted') ?>">
                                                    <?= e(ucfirst($resp['status_respon'])) ?>
                                                </span>
                                            </div>
                                            <div style="color: var(--text-muted); margin: 4px 0;">
                                                <?= e($resp['nama_kecamatan']) ?> &middot; <?= e(format_phone($resp['telepon_pendonor'])) ?>
                                            </div>
                                            <div style="font-style: italic; margin-bottom: 8px;">&ldquo;<?= e($resp['pesan']) ?>&rdquo;</div>

                                            <?php if ($resp['status_respon'] === 'menunggu' && $canAcceptResponses): ?>
                                                <?php if ((int) ($req['kantong_terisi'] ?? 0) >= (int) $req['jumlah_kantong']): ?>
                                                    <div style="font-size: 12.5px; color: var(--text-muted);">Kuota kantong sudah terisi (<?= (int) $req['kantong_terisi'] ?>/<?= (int) $req['jumlah_kantong'] ?>).</div>
                                                <?php else: ?>
                                                    <form method="post" action="<?= e(url('actions/konfirmasi_donor.php')) ?>" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="id_respon" value="<?= (int) $resp['id'] ?>">
                                                        <input type="date" name="tanggal_jadwal" class="form-control" style="height: 36px; width: auto; font-size: 12.5px;" value="<?= e(date('Y-m-d', strtotime($req['tanggal_dibutuhkan']))) ?>" min="<?= e(date('Y-m-d')) ?>">
                                                        <button type="submit" class="btn btn-primary btn-sm">Konfirmasi &amp; Jadwalkan</button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php elseif (!empty($resp['id_donasi']) && $resp['status_donasi'] === 'terjadwal'): ?>
                                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                    <form method="post" action="<?= e(url('actions/selesaikan_donasi.php')) ?>">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="id_donasi" value="<?= (int) $resp['id_donasi'] ?>">
                                                        <input type="hidden" name="outcome" value="selesai">
                                                        <button type="submit" class="btn btn-primary btn-sm">Tandai Donasi Selesai</button>
                                                    </form>
                                                    <form method="post" action="<?= e(url('actions/selesaikan_donasi.php')) ?>">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="id_donasi" value="<?= (int) $resp['id_donasi'] ?>">
                                                        <input type="hidden" name="outcome" value="tidak dilanjutkan">
                                                        <button type="submit" class="btn btn-outline btn-sm">Tidak Dilanjutkan</button>
                                                    </form>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if ($canAcceptResponses): ?>
                                    <form method="post" action="<?= e(url('actions/batalkan_permintaan.php')) ?>" style="margin-top: 14px;" onsubmit="return confirm('Yakin ingin membatalkan permintaan darah ini?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id_permintaan" value="<?= (int) $req['id'] ?>">
                                        <button type="submit" class="btn btn-outline-red btn-sm btn-full">Batalkan Permintaan</button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php
                                $isBloodMatch = (int) ($authUser['id_golongan_darah'] ?? 0) === (int) $req['id_golongan_darah'];
                                $isStockReady = ($authUser['stok'] ?? '') === 'tersedia';

                                // Cek jeda 60 hari terhadap tanggal dibutuhkan (selaras dengan trg_respon_cek)
                                $isIntervalOk = true;
                                $intervalReason = '';
                                if (!empty($authUser['id_pendonor'])) {
                                    $stmtLast = $pdo->prepare("
                                        SELECT GREATEST(
                                            COALESCE((SELECT MAX(riwayat_donor_terakhir) FROM riwayat_kesehatan WHERE id_pendonor = :pid1), '1000-01-01'),
                                            COALESCE((SELECT MAX(d.tanggal_selesai) FROM donasi d JOIN respon_donor r ON r.id = d.id_respon WHERE r.id_pendonor = :pid2 AND d.status_donasi = 'selesai'), '1000-01-01')
                                        ) AS last_dt
                                    ");
                                    $stmtLast->execute([
                                        ':pid1' => (int) $authUser['id_pendonor'],
                                        ':pid2' => (int) $authUser['id_pendonor'],
                                    ]);
                                    $lastDt = $stmtLast->fetchColumn();
                                    if ($lastDt && $lastDt !== '1000-01-01') {
                                        $diffDays = (int) (new DateTimeImmutable(substr((string) $lastDt, 0, 10)))
                                            ->diff(new DateTimeImmutable(substr((string) $req['tanggal_dibutuhkan'], 0, 10)))
                                            ->format('%r%a');
                                        if ($diffDays < DONATION_INTERVAL_DAYS) {
                                            $isIntervalOk = false;
                                            $intervalReason = 'Jeda donor Anda dari donasi terakhir belum mencapai 60 hari hingga tanggal dibutuhkan.';
                                        }
                                    }
                                }
                                ?>
                                <?php if (!$canAcceptResponses): ?>
                                    <p class="section-sub" style="font-size: 13px;">Permintaan ini berstatus <?= e(strtolower($reqStatusMeta['label'])) ?> dan tidak menerima respons baru.</p>
                                <?php elseif ($userDonorResponse): ?>
                                    <div class="alert alert-success" style="font-size: 13px; padding: 10px 14px;">
                                        Anda telah merespons permintaan ini (Status: <?= e(ucfirst($userDonorResponse['status_respon'])) ?>).
                                    </div>
                                <?php elseif (!$isBloodMatch): ?>
                                    <div class="alert alert-error" style="font-size: 13px; padding: 10px 14px; margin-bottom: 10px;">
                                        Golongan darah Anda (<strong><?= e($authUser['golongan_darah']) ?></strong>) berbeda dengan kebutuhan permintaan (<strong><?= e($reqBlood) ?></strong>). Anda hanya dapat mendonor untuk golongan darah yang sama.
                                    </div>
                                    <button type="button" class="btn btn-disabled btn-full btn-sm" disabled>
                                        Tidak Bisa Mendonor (Golongan Berbeda)
                                    </button>
                                <?php elseif (!$isStockReady): ?>
                                    <div class="alert alert-error" style="font-size: 13px; padding: 10px 14px; margin-bottom: 10px;">
                                        Status stok darah Anda saat ini <strong>Tidak tersedia</strong>. Ubah status di <a href="<?= e(url('profil.php')) ?>" style="text-decoration: underline;">Profil</a> jika sudah siap mendonor.
                                    </div>
                                    <button type="button" class="btn btn-disabled btn-full btn-sm" disabled>
                                        Tidak Bisa Mendonor (Stok Tidak Tersedia)
                                    </button>
                                <?php elseif (!$isIntervalOk): ?>
                                    <div class="alert alert-error" style="font-size: 13px; padding: 10px 14px; margin-bottom: 10px;">
                                        <?= e($intervalReason) ?>
                                    </div>
                                    <button type="button" class="btn btn-disabled btn-full btn-sm" disabled>
                                        Jeda Donor Belum 60 Hari
                                    </button>
                                <?php else: ?>
                                    <form method="post" action="<?= e(url('actions/respon_permintaan.php')) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id_permintaan" value="<?= (int) $req['id'] ?>">
                                        <div class="form-group" style="margin-bottom: 10px;">
                                            <label for="pesan-respon" class="form-label">Pesan untuk pemohon</label>
                                            <input type="text" id="pesan-respon" name="pesan" class="form-control" style="height: 38px;" placeholder="Contoh: Saya siap mendonorkan darah." value="Saya siap mendonorkan darah.">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-full btn-sm">Saya Bersedia Mendonor</button>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </aside>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
