<?php
session_start();
require_once 'config/db.php';
require_once 'includes/tentang_helper.php';

$page_title = 'Utama';

$sejarah   = getSejarahData($conn);
$profil    = getProfilData($conn);

$pengurus_q = $conn->query("SELECT * FROM pengurus WHERE aktif=1 ORDER BY urutan ASC, id ASC LIMIT 12");
$pengurus_list = $pengurus_q ? $pengurus_q->fetch_all(MYSQLI_ASSOC) : [];
$periode = '';
foreach ($pengurus_list as $p) { if (!empty($p['periode'])) { $periode = $p['periode']; break; } }

$galeri_q = $conn->query("SELECT * FROM galeri ORDER BY created_at DESC, id DESC LIMIT 3");
$galeri_list = $galeri_q ? $galeri_q->fetch_all(MYSQLI_ASSOC) : [];

$artikel_q = $conn->query("SELECT * FROM kegiatan WHERE status='aktif' ORDER BY tanggal DESC, id DESC LIMIT 3");
$artikel_list = $artikel_q ? $artikel_q->fetch_all(MYSQLI_ASSOC) : [];

$notice_q = $conn->query("SELECT judul FROM pengumuman WHERE status='aktif' ORDER BY tanggal DESC, id DESC LIMIT 2");
$notice_list = $notice_q ? $notice_q->fetch_all(MYSQLI_ASSOC) : [];

include 'includes/header.php';
?>

<?php if (!empty($notice_list)): ?>
<div class="notice-bar">
    <div class="container">
        <span class="tag">PENGUMUMAN</span>
        <?php foreach ($notice_list as $i => $n): ?><?= $i ? ' &nbsp;•&nbsp; ' : '' ?><?= htmlspecialchars($n['judul']) ?><?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- HERO -->
<section class="hero-ikb">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <h1 class="hero-title">IKB-PMPT</h1>
                <div class="hero-sub">Korwil Tangerang.</div>
                <p class="hero-desc">
                    Organisasi kekeluargaan yang mewadahi pelajar dan mahasiswa dari Pegunungan Tolikara, Papua,
                    yang sedang menuntut ilmu di wilayah Tangerang. Dibentuk oleh para senior asal Kabupaten Tolikara
                    untuk mempererat persaudaraan, meningkatkan kualitas pendidikan, dan menyuarakan aspirasi anggota.
                </p>
                <div class="hero-slogan">Bersatu, Berprestasi, Berkontribusi untuk Papua</div>
            </div>
            <div class="col-lg-5 hero-logo-wrap">
                <div class="hero-logo-circle">
                    <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo resmi IKB-PMPT Korwil Tangerang">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROFIL SINGKAT -->
<section class="sec">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <img src="<?= BASE_URL ?>assets/img/dokumentasi-ikbpmpt.png" alt="Dokumentasi anggota IKB-PMPT Korwil Tangerang" class="rounded-img">
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="sec-head left" style="margin-bottom:24px;">
                    <h2>Profil Singkat</h2>
                </div>
                <p>
                    <strong>IKB-PMPT (Ikatan Keluarga Besar Pelajar dan Mahasiswa Pegunungan Tolikara) Korwil Tangerang</strong>
                    resmi berdiri pada <strong><?= htmlspecialchars($sejarah['tanggal_berdiri']) ?></strong> dan merupakan bagian dari
                    IKB-PMPT Se-Jawa dan Bali. Organisasi ini menjadi rumah bersama bagi mahasiswa dan pelajar asal Kabupaten Tolikara
                    di <?= htmlspecialchars($sejarah['kota_studi']) ?>.
                </p>
                <a href="<?= BASE_URL ?>profil.php" class="btn-g btn d-inline-block mt-2">Baca Profil &amp; Sejarah</a>
            </div>
        </div>
    </div>
</section>

<!-- VISI & MISI -->
<section class="sec sec-soft">
    <div class="container">
        <div class="sec-head">
            <h2>Visi dan Misi</h2>
            <p>Arah dan tujuan IKB-PMPT Korwil Tangerang</p>
        </div>
        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <div class="visi-card">
                    <h3>Visi</h3>
                    <p><?= htmlspecialchars($profil['visi']) ?></p>
                </div>
            </div>
            <div class="col-lg-7">
                <h3 class="mb-2" style="font-size:1.3rem;">Misi</h3>
                <ol class="misi-list">
                    <?php foreach (array_slice($profil['misi'], 0, 5) as $m): ?>
                    <li><?= htmlspecialchars($m) ?></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>visi-misi.php" class="btn-g-outline btn">Lihat Visi &amp; Misi</a>
        </div>
    </div>
</section>

<!-- STRUKTUR KEPENGURUSAN -->
<section class="sec">
    <div class="container">
        <div class="sec-head">
            <h2>Struktur Kepengurusan</h2>
            <p><?= $periode ? 'Pengurus Sekarang Periode ' . htmlspecialchars($periode) : 'Pengurus Sekarang' ?></p>
        </div>
        <?php if (empty($pengurus_list)): ?>
        <div class="empty-state"><i class="fas fa-users d-block"></i>Data pengurus belum tersedia.</div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($pengurus_list as $p): ?>
            <div class="col-lg-3 col-md-4 col-6"><?php kartuPengurus($p); ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="text-center mt-5">
            <a href="<?= BASE_URL ?>pengurus.php" class="btn-g btn">Lihat Struktur Kepengurusan</a>
        </div>
    </div>
</section>

<!-- GALERI -->
<section class="sec sec-soft">
    <div class="container">
        <div class="sec-head">
            <h2>Galeri Kegiatan</h2>
            <p>Kilasan dokumentasi dari kegiatan IKB-PMPT Korwil Tangerang</p>
        </div>
        <?php if (empty($galeri_list)): ?>
        <div class="empty-state"><i class="fas fa-images d-block"></i>Dokumentasi kegiatan belum tersedia.</div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($galeri_list as $g): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card-x">
                    <a href="<?= BASE_URL ?>galeri-detail.php?id=<?= (int)$g['id'] ?>" class="thumb" style="aspect-ratio:4/3;">
                        <?php if (uploadAda($g['gambar'])): ?>
                        <img src="<?= BASE_URL ?>assets/img/uploads/<?= htmlspecialchars($g['gambar']) ?>" alt="<?= htmlspecialchars($g['judul']) ?>" loading="lazy">
                        <?php else: ?><div class="thumb-empty"><i class="fas fa-image"></i></div><?php endif; ?>
                    </a>
                    <div class="body">
                        <h4><a href="<?= BASE_URL ?>galeri-detail.php?id=<?= (int)$g['id'] ?>"><?= htmlspecialchars($g['judul']) ?></a></h4>
                        <div class="meta mb-2"><i class="far fa-calendar"></i><?= formatTanggal(substr($g['created_at'], 0, 10)) ?></div>
                        <a href="<?= BASE_URL ?>galeri-detail.php?id=<?= (int)$g['id'] ?>" class="link-more">Lihat <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="text-center mt-5">
            <a href="<?= BASE_URL ?>galeri.php" class="btn-g-outline btn">Lihat Semua Galeri</a>
        </div>
    </div>
</section>

<!-- ARTIKEL -->
<section class="sec">
    <div class="container">
        <div class="sec-head">
            <h2>Artikel</h2>
            <p>Kilasan artikel dan berita kegiatan terbaru</p>
        </div>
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
                        <h4><a href="<?= BASE_URL ?>artikel-detail.php?id=<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['judul']) ?></a></h4>
                        <div class="meta"><i class="far fa-calendar"></i><?= formatTanggal($a['tanggal']) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="text-center mt-5">
            <a href="<?= BASE_URL ?>artikel.php" class="btn-g-outline btn">Lihat Artikel Lain</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
