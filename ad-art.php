<?php
session_start();
require_once 'config/db.php';
require_once 'includes/tentang_helper.php';

$page_title = 'Anggaran Dasar & Anggaran Rumah Tangga (AD/ART)';
$adart_list = getAdArtList($conn, true);

// Pisahkan butir menjadi Anggaran Dasar (AD) dan Anggaran Rumah Tangga (ART).
// 1) Jika judul bab memuat "ART"/"Rumah Tangga" -> ART; memuat "AD"/"Anggaran Dasar" -> AD.
// 2) Jika tidak ada penanda, dikelompokkan berdasarkan kata kunci isi bab.
function jenisAdArt($bab) {
    if (preg_match('/\b(ART|Anggaran\s+Rumah\s+Tangga)\b/i', $bab)) return 'art';
    if (preg_match('/\b(AD|Anggaran\s+Dasar)\b/i', $bab)) return 'ad';
    if (preg_match('/hak|kewajiban|struktur|kepengurusan|keuangan|disiplin|tata\s*kerja|penutup/i', $bab)) return 'art';
    return 'ad';
}
$ad = []; $art = [];
foreach ($adart_list as $row) {
    if (jenisAdArt($row['bab']) === 'art') $art[] = $row; else $ad[] = $row;
}

// Dokumen PDF (opsional): letakkan file di assets/docs/ (mis. ad-art.pdf, anggaran-dasar.pdf, anggaran-rumah-tangga.pdf)
function cariPdf($nama) {
    foreach ($nama as $n) {
        if (is_file(__DIR__ . '/assets/docs/' . $n)) return BASE_URL . 'assets/docs/' . $n;
    }
    return null;
}
$pdf_gabungan = cariPdf(['ad-art.pdf', 'adart.pdf', 'AD-ART.pdf']);
$pdf_ad       = cariPdf(['anggaran-dasar.pdf', 'ad.pdf']);
$pdf_art      = cariPdf(['anggaran-rumah-tangga.pdf', 'art.pdf']);

function tampilPdf($url, $judul) {
    if (!$url) return;
    ?>
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener" class="btn-g-outline btn btn-sm"><i class="fas fa-eye me-1"></i> Lihat <?= htmlspecialchars($judul) ?></a>
            <a href="<?= htmlspecialchars($url) ?>" download class="btn-g btn btn-sm"><i class="fas fa-download me-1"></i> Unduh PDF</a>
        </div>
        <iframe src="<?= htmlspecialchars($url) ?>" class="pdf-frame" title="<?= htmlspecialchars($judul) ?>"></iframe>
    </div>
    <?php
}

function tampilButir($list, $idAcc) {
    if (empty($list)) {
        echo '<div class="empty-state" style="padding:28px 0;"><i class="fas fa-file-alt d-block"></i>Belum ada butir yang tersimpan.</div>';
        return;
    }
    echo '<div class="accordion adart-acc" id="' . $idAcc . '">';
    foreach ($list as $i => $row) {
        $cid = $idAcc . '-c' . (int)$row['id'];
        echo '<div class="accordion-item"><h3 class="accordion-header">';
        echo '<button class="accordion-button ' . ($i === 0 ? '' : 'collapsed') . '" type="button" data-bs-toggle="collapse" data-bs-target="#' . $cid . '" aria-expanded="' . ($i === 0 ? 'true' : 'false') . '">' . htmlspecialchars($row['bab']) . '</button></h3>';
        echo '<div id="' . $cid . '" class="accordion-collapse collapse ' . ($i === 0 ? 'show' : '') . '" data-bs-parent="#' . $idAcc . '"><div class="accordion-body">' . nl2br(htmlspecialchars($row['isi'])) . '</div></div></div>';
    }
    echo '</div>';
}

include 'includes/header.php';
pageHead('Anggaran Dasar & Anggaran Rumah Tangga (AD/ART)', 'Pedoman dan aturan organisasi IKB-PMPT Korwil Tangerang', [['Tentang Kami', null], ['AD/ART', null]]);
?>

<section class="sec">
    <div class="container" style="max-width:920px;">
        <div class="adart-tabs">
            <a href="#anggaran-dasar">Anggaran Dasar</a>
            <a href="#anggaran-rumah-tangga">Anggaran Rumah Tangga</a>
        </div>

        <?php tampilPdf($pdf_gabungan, 'Dokumen AD/ART'); ?>

        <div class="adart-block" id="anggaran-dasar">
            <h2>Anggaran Dasar</h2>
            <?php tampilPdf($pdf_ad, 'Anggaran Dasar'); ?>
            <?php tampilButir($ad, 'accAD'); ?>
        </div>

        <div class="adart-block" id="anggaran-rumah-tangga">
            <h2>Anggaran Rumah Tangga</h2>
            <?php tampilPdf($pdf_art, 'Anggaran Rumah Tangga'); ?>
            <?php tampilButir($art, 'accART'); ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
