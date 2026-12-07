<?php
session_start();
require_once 'config/db.php';

$page_title = 'Galeri';

$per_page = 12;
$total = (int)($conn->query("SELECT COUNT(*) c FROM galeri")->fetch_assoc()['c'] ?? 0);
$pages = max(1, (int)ceil($total / $per_page));
$page  = min($pages, max(1, (int)($_GET['page'] ?? 1)));
$offset = ($page - 1) * $per_page;

$q = $conn->query("SELECT * FROM galeri ORDER BY created_at DESC, id DESC LIMIT $per_page OFFSET $offset");
$galeri_list = $q ? $q->fetch_all(MYSQLI_ASSOC) : [];

include 'includes/header.php';
pageHead('Galeri', 'Dokumentasi foto kegiatan IKB-PMPT Korwil Tangerang', [['Galeri', null]]);
?>

<section class="sec">
    <div class="container">
        <?php if (empty($galeri_list)): ?>
        <div class="empty-state"><i class="fas fa-images d-block"></i>Dokumentasi kegiatan belum tersedia.</div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($galeri_list as $g): $src = BASE_URL . 'assets/img/uploads/' . $g['gambar']; ?>
            <div class="col-lg-4 col-md-6">
                <div class="card-x gal-card">
                    <?php if (uploadAda($g['gambar'])): ?>
                    <a href="<?= htmlspecialchars($src) ?>" class="thumb" data-lightbox="<?= htmlspecialchars($src) ?>" data-caption="<?= htmlspecialchars($g['judul']) ?>" aria-label="Perbesar foto <?= htmlspecialchars($g['judul']) ?>">
                        <img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($g['judul']) ?>" loading="lazy">
                        <span class="zoom"><i class="fas fa-expand"></i></span>
                    </a>
                    <?php else: ?>
                    <div class="thumb"><div class="thumb-empty"><i class="fas fa-image"></i></div></div>
                    <?php endif; ?>
                    <div class="body">
                        <h4><a href="<?= BASE_URL ?>galeri-detail.php?id=<?= (int)$g['id'] ?>"><?= htmlspecialchars($g['judul']) ?></a></h4>
                        <div class="meta mb-2">
                            <i class="far fa-calendar"></i><?= formatTanggal(substr($g['created_at'], 0, 10)) ?>
                            <?php if (!empty($g['kategori'])): ?> &nbsp; <i class="fas fa-tag"></i><?= htmlspecialchars(ucfirst($g['kategori'])) ?><?php endif; ?>
                        </div>
                        <a href="<?= BASE_URL ?>galeri-detail.php?id=<?= (int)$g['id'] ?>" class="link-more">Lihat <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($pages > 1): ?>
        <div class="pagination-x">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <?php if ($i === $page): ?><span class="on"><?= $i ?></span>
                <?php else: ?><a href="?page=<?= $i ?>"><?= $i ?></a><?php endif; ?>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/lightbox.php'; ?>
<?php include 'includes/footer.php'; ?>
