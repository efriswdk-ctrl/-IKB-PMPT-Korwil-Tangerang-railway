<?php
session_start();
require_once 'config/db.php';
require_once 'includes/tentang_helper.php';

$page_title = 'Sejarah';
$sejarah    = getSejarahData($conn);
$milestones = getSejarahMilestones($conn);
$paragraf   = preg_split('/\n\s*\n/', trim($sejarah['konten']));

include 'includes/header.php';
pageHead('Sejarah', 'Sejarah berdirinya IKB-PMPT Korwil Tangerang', [['Tentang Kami', null], ['Sejarah', null]]);
?>

<!-- Identitas -->
<section class="sec">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="logo-panel">
                    <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo resmi IKB-PMPT Korwil Tangerang">
                </div>
            </div>
            <div class="col-lg-7">
                <h2 style="font-size:2rem;">IKB-PMPT Korwil Tangerang</h2>
                <p class="mt-2 mb-0">Ikatan Keluarga Besar Pelajar dan Mahasiswa Pegunungan Tolikara, wadah bagi pelajar dan mahasiswa asal Kabupaten Tolikara, Papua, yang menuntut ilmu di wilayah Tangerang.</p>
                <div class="fact-grid">
                    <div class="fact"><small>Resmi berdiri</small><strong><?= htmlspecialchars($sejarah['tanggal_berdiri']) ?></strong></div>
                    <div class="fact"><small>Kota studi</small><strong><?= htmlspecialchars($sejarah['kota_studi']) ?></strong></div>
                    <div class="fact"><small>Asal anggota</small><strong><?= htmlspecialchars($sejarah['asal_daerah']) ?></strong></div>
                    <div class="fact"><small>MUBES I</small><strong><?= htmlspecialchars($sejarah['mubes_1']) ?></strong></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah -->
<section class="sec sec-soft" id="sejarah">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-7">
                <div class="sec-head left" style="margin-bottom:24px;">
                    <h2>Sejarah</h2>
                    <p><?= htmlspecialchars($sejarah['judul']) ?></p>
                </div>
                <div class="sejarah-text">
                    <?php foreach ($paragraf as $para): ?>
                    <p><?= nl2br(htmlspecialchars(trim($para))) ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="<?= BASE_URL ?>assets/img/dokumentasi-ikbpmpt.png" alt="Dokumentasi kebersamaan anggota IKB-PMPT Korwil Tangerang" class="rounded-img">
                <p class="meta mt-2 mb-0 text-center">Dokumentasi kebersamaan anggota IKB-PMPT</p>
            </div>
        </div>
    </div>
</section>

<!-- Tonggak sejarah -->
<?php if (!empty($milestones)): ?>
<section class="sec sec-soft">
    <div class="container" style="max-width:820px;">
        <div class="sec-head">
            <h2>Tonggak Sejarah</h2>
        </div>
        <div class="tl">
            <?php foreach ($milestones as $m): ?>
            <div class="tl-item">
                <div class="when"><?= htmlspecialchars($m['tahun']) ?></div>
                <h5><?= htmlspecialchars($m['judul']) ?></h5>
                <?php if (!empty($m['keterangan'])): ?><p><?= htmlspecialchars($m['keterangan']) ?></p><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
