<?php
session_start();
require_once 'config/db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM galeri WHERE id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$g = $stmt->get_result()->fetch_assoc();

if (!$g) {
    http_response_code(404);
    $page_title = 'Dokumentasi tidak ditemukan';
    include 'includes/header.php';
    pageHead('Dokumentasi tidak ditemukan', '', [['Galeri', BASE_URL . 'galeri.php']]);
    echo '<section class="sec"><div class="container"><div class="empty-state"><i class="fas fa-images d-block"></i>Dokumentasi yang Anda cari tidak tersedia.<div class="mt-3"><a href="' . BASE_URL . 'galeri.php" class="btn-g btn">Kembali ke Galeri</a></div></div></div></section>';
    include 'includes/footer.php';
    exit;
}

$page_title = $g['judul'];
$src = BASE_URL . 'assets/img/uploads/' . $g['gambar'];

$lain_q = $conn->prepare("SELECT * FROM galeri WHERE id<>? ORDER BY created_at DESC, id DESC LIMIT 3");
$lain_q->bind_param('i', $id);
$lain_q->execute();
$lain = $lain_q->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
pageHead($g['judul'], '', [['Galeri', BASE_URL . 'galeri.php'], [ringkas($g['judul'], 40), null]]);
?>

<section class="sec">
    <div class="container" style="max-width:960px;">
        <?php if (uploadAda($g['gambar'])): ?>
        <img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($g['judul']) ?>" class="detail-photo" data-lightbox="<?= htmlspecialchars($src) ?>" data-caption="<?= htmlspecialchars($g['judul']) ?>">
        <p class="meta mt-2"><i class="fas fa-search-plus"></i>Klik foto untuk memperbesar</p>
        <?php endif; ?>
        <div class="d-flex flex-wrap gap-3 align-items-center meta my-3">
            <span><i class="far fa-calendar"></i><?= formatTanggal(substr($g['created_at'], 0, 10)) ?></span>
            <?php if (!empty($g['kategori'])): ?><span class="chip"><?= htmlspecialchars(ucfirst($g['kategori'])) ?></span><?php endif; ?>
        </div>
        <?php if (!empty($g['deskripsi'])): ?>
        <div class="article-body"><?= nl2br(htmlspecialchars($g['deskripsi'])) ?></div>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>galeri.php" class="btn-g-outline btn mt-4"><i class="fas fa-arrow-left me-2"></i>Kembali ke Galeri</a>

        <?php if (!empty($lain)): ?>
        <h3 class="mt-5 mb-4" style="font-size:1.4rem;">Dokumentasi Lainnya</h3>
        <div class="row g-4">
            <?php foreach ($lain as $l): ?>
            <div class="col-md-4">
                <div class="card-x">
                    <a href="<?= BASE_URL ?>galeri-detail.php?id=<?= (int)$l['id'] ?>" class="thumb" style="aspect-ratio:4/3;">
                        <?php if (uploadAda($l['gambar'])): ?>
                        <img src="<?= BASE_URL ?>assets/img/uploads/<?= htmlspecialchars($l['gambar']) ?>" alt="<?= htmlspecialchars($l['judul']) ?>" loading="lazy">
                        <?php else: ?><div class="thumb-empty"><i class="fas fa-image"></i></div><?php endif; ?>
                    </a>
                    <div class="body"><h4 style="margin:0;"><a href="<?= BASE_URL ?>galeri-detail.php?id=<?= (int)$l['id'] ?>"><?= htmlspecialchars($l['judul']) ?></a></h4></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/lightbox.php'; ?>
<?php include 'includes/footer.php'; ?>
