<?php
session_start();
require_once 'config/db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM kegiatan WHERE id=? AND status='aktif' LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$a = $stmt->get_result()->fetch_assoc();

if (!$a) {
    http_response_code(404);
    $page_title = 'Artikel tidak ditemukan';
    include 'includes/header.php';
    pageHead('Artikel tidak ditemukan', '', [['Artikel', BASE_URL . 'artikel.php']]);
    echo '<section class="sec"><div class="container"><div class="empty-state"><i class="fas fa-newspaper d-block"></i>Artikel yang Anda cari tidak tersedia.<div class="mt-3"><a href="' . BASE_URL . 'artikel.php" class="btn-g btn">Kembali ke Artikel</a></div></div></div></section>';
    include 'includes/footer.php';
    exit;
}

$page_title = $a['judul'];
$lain_q = $conn->prepare("SELECT id, judul, tanggal FROM kegiatan WHERE status='aktif' AND id<>? ORDER BY tanggal DESC, id DESC LIMIT 4");
$lain_q->bind_param('i', $id);
$lain_q->execute();
$lain = $lain_q->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
pageHead($a['judul'], '', [['Artikel', BASE_URL . 'artikel.php'], [ringkas($a['judul'], 40), null]]);
?>

<section class="sec">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <?php if (uploadAda($a['gambar'])): ?>
                <img src="<?= BASE_URL ?>assets/img/uploads/<?= htmlspecialchars($a['gambar']) ?>" alt="<?= htmlspecialchars($a['judul']) ?>" class="article-cover mb-4">
                <?php endif; ?>
                <div class="d-flex flex-wrap gap-3 align-items-center meta mb-3">
                    <span class="chip">Kegiatan</span>
                    <span><i class="far fa-calendar"></i><?= formatTanggal($a['tanggal']) ?></span>
                    <?php if (!empty($a['lokasi'])): ?><span><i class="fas fa-map-marker-alt"></i><?= htmlspecialchars($a['lokasi']) ?></span><?php endif; ?>
                </div>
                <div class="article-body"><?= nl2br(htmlspecialchars($a['deskripsi'])) ?></div>
                <a href="<?= BASE_URL ?>artikel.php" class="btn-g-outline btn mt-4"><i class="fas fa-arrow-left me-2"></i>Kembali ke Artikel</a>
            </div>
            <div class="col-lg-4">
                <?php if (!empty($lain)): ?>
                <div class="info-card">
                    <h4 class="mb-3">Artikel Lainnya</h4>
                    <?php foreach ($lain as $l): ?>
                    <div class="mb-3 pb-3" style="border-bottom:1px solid var(--g-line);">
                        <a href="<?= BASE_URL ?>artikel-detail.php?id=<?= (int)$l['id'] ?>" style="font-weight:600;color:var(--g-dark);"><?= htmlspecialchars($l['judul']) ?></a>
                        <div class="meta"><?= formatTanggal($l['tanggal']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
