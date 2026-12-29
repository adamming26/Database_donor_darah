<?php
/**
 * HALAMAN 2 — MASUK / LOGIN (Foto latar + overlay merah transparan, PDF hal 4)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$pdo = getDB();
if (is_logged_in()) {
    redirect_to('profil.php');
}

$pageTitle = 'Masuk';
$activePage = 'login';
$errorMsg = '';
$emailValue = '';

$redirectTarget = trim((string) ($_GET['redirect'] ?? $_POST['redirect'] ?? ''));
if ($redirectTarget === '' || str_contains($redirectTarget, '://') || str_starts_with($redirectTarget, '//')) {
    $redirectTarget = 'profil.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errorMsg = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $emailValue = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $result = attempt_login($pdo, $emailValue, $password);
        if ($result['ok']) {
            set_flash('success', 'Selamat datang kembali, ' . $result['user']['nama'] . '!');
            redirect_to(ltrim($redirectTarget, '/'));
        } else {
            $errorMsg = $result['error'];
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="auth-photo-hero login-hero-section" style="background-image: url('<?= e(url('assets/images/auth-bg.jpg')) ?>');">
    <div class="container">
        <div class="login-layout">
            <div class="login-copy">
                <span class="eyebrow-pill-white">MASUK</span>
                <h1>Selamat datang kembali, pahlawan darah.</h1>
                <p>Masuk untuk merespons permintaan, memperbarui ketersediaan, dan memantau jadwal donor Anda.</p>
            </div>

            <div class="login-card">
                <h2>Masuk ke akun</h2>

                <?php if ($errorMsg !== ''): ?>
                    <div class="alert alert-error" style="margin-bottom: 18px;" role="alert">
                        <span><?= e($errorMsg) ?></span>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= e(url('login.php')) ?>" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="redirect" value="<?= e($redirectTarget) ?>">

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control"
                               placeholder="nama@gmail.com"
                               value="<?= e($emailValue) ?>"
                               required
                               autocomplete="email">
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Kata sandi</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Masukkan kata sandi"
                               required
                               autocomplete="current-password">
                    </div>

                    <button type="submit" class="btn btn-primary btn-full" style="margin-top: 6px;">Masuk</button>
                </form>

                <p class="login-footer-text">
                    Belum punya akun? <a href="<?= e(url('daftar-pendonor.php')) ?>">Daftar sebagai pendonor</a>
                </p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
