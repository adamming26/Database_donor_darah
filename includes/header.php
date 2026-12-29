<?php
/**
 * Header & Navbar konsisten di seluruh 8 halaman sesuai desain PDF baru (1440px).
 */

declare(strict_types=1);

$pageTitle = $pageTitle ?? APP_NAME;
$activePage = $activePage ?? '';
$pdo = $pdo ?? getDB();
$authUser = $authUser ?? current_user($pdo);
$notifData = $authUser ? fetch_user_notifications($pdo, (int) $authUser['id'], 8) : ['unread_count' => 0, 'items' => []];
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="page-body">
    <header class="site-header">
        <div class="container navbar-inner">
            <a href="<?= e(url('index.php')) ?>" class="brand-logo" aria-label="Beranda Donor Darah Kendari">
                <span class="brand-square" aria-hidden="true">
                    <svg width="16" height="20" viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 1.5C12 1.5 2.5 12.4 2.5 19.5C2.5 24.747 6.753 29 12 29C17.247 29 21.5 24.747 21.5 19.5C21.5 12.4 12 1.5 12 1.5Z" fill="#FFFFFF"/>
                    </svg>
                </span>
                <span class="brand-text">
                    <span class="brand-line-top">DONOR DARAH</span>
                    <span class="brand-line-bottom">KENDARI</span>
                </span>
            </a>

            <button class="nav-toggle" type="button" id="navToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="navMenu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav-menu" id="navMenu" aria-label="Navigasi utama">
                <ul class="nav-links">
                    <li>
                        <a href="<?= e(url('index.php')) ?>" class="nav-link <?= $activePage === 'beranda' ? 'active' : '' ?>">Beranda</a>
                    </li>
                    <li>
                        <a href="<?= e(url('cari-pendonor.php')) ?>" class="nav-link <?= $activePage === 'cari-pendonor' ? 'active' : '' ?>">Cari Pendonor</a>
                    </li>
                    <li>
                        <a href="<?= e(url('permintaan-darah.php')) ?>" class="nav-link <?= $activePage === 'permintaan-darah' ? 'active' : '' ?>">Permintaan Darah</a>
                    </li>
                    <?php if (!$authUser): ?>
                        <li>
                            <a href="<?= e(url('daftar-pendonor.php')) ?>" class="nav-link <?= $activePage === 'daftar-pendonor' ? 'active' : '' ?>">Jadi Pendonor</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="nav-actions">
                    <?php if ($authUser): ?>
                        <div class="notif-wrapper">
                            <button type="button" class="notif-btn" id="notifToggle" aria-label="Lihat notifikasi" aria-expanded="false">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                                </svg>
                                <?php if ($notifData['unread_count'] > 0): ?>
                                    <span class="notif-badge"><?= (int) $notifData['unread_count'] ?></span>
                                <?php endif; ?>
                            </button>

                            <div class="notif-dropdown" id="notifDropdown" hidden>
                                <div class="notif-dropdown-header">
                                    <strong>Notifikasi</strong>
                                    <?php if ($notifData['unread_count'] > 0): ?>
                                        <form method="post" action="<?= e(url('actions/baca_notifikasi.php')) ?>" class="inline-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="all" value="1">
                                            <input type="hidden" name="redirect" value="<?= e($_SERVER['REQUEST_URI'] ?? url('profil.php')) ?>">
                                            <button type="submit" class="link-btn-sm">Tandai semua dibaca</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <div class="notif-dropdown-list">
                                    <?php if (empty($notifData['items'])): ?>
                                        <p class="notif-empty">Belum ada notifikasi.</p>
                                    <?php else: ?>
                                        <?php foreach ($notifData['items'] as $nItem): ?>
                                            <a href="<?= e(url('permintaan-darah.php?id=' . (int) $nItem['id_permintaan'])) ?>"
                                               class="notif-dropdown-item <?= $nItem['status_baca'] === 'belum dibaca' ? 'is-unread' : '' ?>">
                                                <div class="notif-item-title"><?= e($nItem['judul']) ?></div>
                                                <div class="notif-item-msg"><?= e($nItem['pesan']) ?></div>
                                                <div class="notif-item-time"><?= e(format_tanggal_id($nItem['tanggal_dibuat'], true, true)) ?></div>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="notif-dropdown-footer">
                                    <a href="<?= e(url('profil.php#notifikasi')) ?>">Lihat semua di Profil &rarr;</a>
                                </div>
                            </div>
                        </div>

                        <a href="<?= e(url('profil.php')) ?>"
                           class="nav-profile-pill <?= in_array($activePage, ['profil', 'edit-profil'], true) ? 'active' : '' ?>">
                            Profil (<?= e(user_initials($authUser['nama'])) ?>)
                        </a>

                        <form method="post" action="<?= e(url('logout.php')) ?>" class="inline-form">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-nav-logout">Keluar</button>
                        </form>
                    <?php else: ?>
                        <a href="<?= e(url('login.php')) ?>" class="btn-nav-login <?= $activePage === 'login' ? 'active' : '' ?>">Masuk</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <?php if ($flash): ?>
            <div class="container flash-container">
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="alert">
                    <span><?= e($flash['message']) ?></span>
                    <button type="button" class="alert-close" aria-label="Tutup pesan">&times;</button>
                </div>
            </div>
        <?php endif; ?>
