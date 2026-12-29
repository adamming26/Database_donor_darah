<?php
/**
 * Footer 4 kolom merah solid konsisten di seluruh halaman (sesuai PDF baru).
 */

declare(strict_types=1);
?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand-row">
                        <span class="footer-brand-square" aria-hidden="true">
                            <svg width="14" height="18" viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 1.5C12 1.5 2.5 12.4 2.5 19.5C2.5 24.747 6.753 29 12 29C17.247 29 21.5 24.747 21.5 19.5C21.5 12.4 12 1.5 12 1.5Z" fill="#C1272D"/>
                            </svg>
                        </span>
                        <span class="footer-brand-name">Donor Darah Kendari</span>
                    </div>
                    <div class="footer-tagline">SATU KANTONG, SATU NYAWA</div>
                </div>

                <div class="footer-col">
                    <h4>Jelajahi</h4>
                    <ul>
                        <li><a href="<?= e(url('index.php')) ?>">Beranda</a></li>
                        <li><a href="<?= e(url('cari-pendonor.php')) ?>">Cari Pendonor</a></li>
                        <li><a href="<?= e(url('permintaan-darah.php')) ?>">Permintaan Darah</a></li>
                        <li><a href="<?= e(url('daftar-pendonor.php')) ?>">Jadi Pendonor</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Akun</h4>
                    <ul>
                        <li><a href="<?= e(url('login.php')) ?>">Masuk</a></li>
                        <li><a href="<?= e(url('daftar-pendonor.php')) ?>">Daftar</a></li>
                        <li><a href="<?= e(url('profil.php')) ?>">Profil</a></li>
                        <li><a href="<?= e(url('verifikasi-petugas.php')) ?>">Verifikasi Petugas</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Lokasi</h4>
                    <p>Kota Kendari, Sulawesi Tenggara</p>
                    <p>11 kecamatan terjangkau</p>
                </div>
            </div>

            <div class="footer-bottom">
                &copy; <?= e(APP_YEAR) ?> <?= e(APP_NAME) ?>
            </div>
        </div>
    </footer>

    <script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
