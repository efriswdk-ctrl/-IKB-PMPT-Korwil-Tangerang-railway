<?php require_once __DIR__ . '/site_info.php'; $socials = siteSocials(); ?>
<footer class="site-footer">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo IKB-PMPT" class="footer-logo">
                    <div>
                        <div class="footer-title">IKB-PMPT</div>
                        <div class="footer-sub">Korwil Tangerang</div>
                    </div>
                </div>
                <p class="footer-text mb-0"><?= htmlspecialchars(SITE_NAMA_LENGKAP) ?></p>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="footer-head">Hubungi Kami</h6>
                <ul class="footer-list">
                    <?php if (SITE_ALAMAT !== ''): ?>
                    <li><i class="fas fa-map-marker-alt"></i><span><?= htmlspecialchars(SITE_ALAMAT) ?></span></li>
                    <?php endif; ?>
                    <?php if (SITE_EMAIL !== ''): ?>
                    <li><i class="fas fa-envelope"></i><a href="mailto:<?= htmlspecialchars(SITE_EMAIL) ?>"><?= htmlspecialchars(SITE_EMAIL) ?></a></li>
                    <?php endif; ?>
                    <?php if (SITE_TELP !== ''): ?>
                    <li><i class="fas fa-phone"></i><span><?= htmlspecialchars(SITE_TELP) ?></span></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="footer-head">Media Sosial</h6>
                <div class="footer-social">
                    <?php foreach ($socials as $s): ?>
                    <a href="<?= htmlspecialchars($s[2]) ?>" title="<?= $s[0] ?>" aria-label="<?= $s[0] ?>" <?= strpos($s[2], 'http') === 0 ? 'target="_blank" rel="noopener"' : '' ?>><i class="<?= $s[1] ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            &copy; <?= date('Y') ?> <strong>IKB-PMPT Korwil Tangerang</strong>. Semua hak dilindungi.
        </div>
    </div>
</footer>

<button class="scroll-top" id="scrollTop" title="Kembali ke atas"><i class="fas fa-chevron-up"></i></button>

<?php include __DIR__ . '/modal_install.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/main.js?v=<?= @filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
        navigator.serviceWorker.register('<?= BASE_URL ?>sw.js').catch(function () {});
    });
}
</script>
</body>
</html>
