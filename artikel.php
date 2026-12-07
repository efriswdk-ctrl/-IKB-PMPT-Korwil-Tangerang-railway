<?php
session_start();
require_once 'config/db.php';

$page_title = 'Artikel';

$per_page = 9;
$total = (int)($conn->query("SELECT COUNT(*) c FROM kegiatan WHERE status='aktif'")->fetch_assoc()['c'] ?? 0);
$pages = max(1, (int)ceil($total / $per_page));
$page  = min($pages, max(1, (int)($_GET['page'] ?? 1)));
$offset = ($page - 1) * $per_page;

$q = $conn->query("SELECT * FROM kegiatan WHERE status='aktif' ORDER BY tanggal DESC, id DESC LIMIT $per_page OFFSET $offset");
$artikel_list = $q ? $q->fetch_all(MYSQLI_ASSOC) : [];

include 'includes/header.php';
pageHead('Artikel', 'Kilasan artikel dan berita kegiatan IKB-PMPT Korwil Tangerang', [['Artikel', null]]);
?>

<section class="sec">
    <div class="container">
        <?php if (empty($artikel_list)): ?>
        <div class="empty-state"><i class="fas fa-newspaper d-block"></i>Belum ada artikel yang dipublikasikan.</div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($artikel_list as $a): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card-x">
                    <a href="<?= BASE_URL ?>artikel-detail.php?id=<?= (int)$a['id'] ?>" class="thumb">
                        <?php if (uploadAda($a['gambar'])): ?>
                        <img src="<?= BASE_URL ?>assets/img/uploads/<?= htmlspecialchars($a['gambar']) ?>" alt="<?= htmlspecialchars($a['judul']) ?>" loading="lazy">
                        <?php else: ?><div class="thumb-empty"><i class="fas fa-newspaper"></i></div><?php endif; ?>
                    </a>
                    <div class="body">
                        <span class="chip">Kegiatan</span>
                        <h3><a href="<?= BASE_URL ?>artikel-detail.php?id=<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['judul']) ?></a></h3>
                        <p class="mb-2" style="font-size:.93rem;"><?= htmlspecialchars(ringkas($a['deskripsi'], 110)) ?></p>
                        <div class="meta"><i class="far fa-calendar"></i><?= formatTanggal($a['tanggal']) ?></div>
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

<?php include 'includes/footer.php'; ?>
