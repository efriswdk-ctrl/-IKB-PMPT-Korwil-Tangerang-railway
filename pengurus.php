<?php
session_start();
require_once 'config/db.php';

$page_title = 'Struktur Pengurus';

$q = $conn->query("SELECT * FROM pengurus WHERE aktif=1 ORDER BY periode DESC, urutan ASC, id ASC");
$semua = $q ? $q->fetch_all(MYSQLI_ASSOC) : [];

// Kelompokkan per periode (periode terbaru di atas)
$grup = [];
foreach ($semua as $p) {
    $key = trim((string)$p['periode']) !== '' ? $p['periode'] : '';
    $grup[$key][] = $p;
}

include 'includes/header.php';
pageHead('Struktur Pengurus', 'Susunan pengurus IKB-PMPT Korwil Tangerang', [['Tentang Kami', null], ['Struktur Pengurus', null]]);
?>

<section class="sec">
    <div class="container">
        <?php if (empty($grup)): ?>
        <div class="empty-state"><i class="fas fa-users d-block"></i>Data pengurus belum tersedia.</div>
        <?php else: ?>
        <?php foreach ($grup as $periode => $daftar): ?>
        <div class="sec-head" style="margin-bottom:36px;">
            <h2>Struktur Pengurus</h2>
            <?php if ($periode !== ''): ?>
            <p><span class="periode-pill">Periode <?= htmlspecialchars($periode) ?></span></p>
            <?php endif; ?>
        </div>
        <div class="row g-4 mb-5">
            <?php foreach ($daftar as $p): ?>
            <div class="col-lg-3 col-md-4 col-6"><?php kartuPengurus($p); ?></div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
