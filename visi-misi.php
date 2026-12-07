<?php
session_start();
require_once 'config/db.php';
require_once 'includes/tentang_helper.php';

$page_title = 'Visi & Misi';
$profil = getProfilData($conn);

include 'includes/header.php';
pageHead('Visi & Misi', 'Arah dan tujuan IKB-PMPT Korwil Tangerang', [['Visi & Misi', null]]);
?>

<section class="sec">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="logo-panel">
                    <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo resmi IKB-PMPT Korwil Tangerang">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="visi-card mb-4">
                    <h3>Visi</h3>
                    <p><?= htmlspecialchars($profil['visi']) ?></p>
                </div>
                <h3 class="mb-2" style="font-size:1.4rem;">Misi</h3>
                <ol class="misi-list">
                    <?php foreach ($profil['misi'] as $m): ?>
                    <li><?= htmlspecialchars($m) ?></li>
                    <?php endforeach; ?>
                </ol>
                <p class="mt-4 mb-0" style="font-weight:600;color:var(--g-dark);">Bersatu, Berprestasi, Berkontribusi untuk Papua</p>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="<?= BASE_URL ?>pengurus.php" class="btn-g btn">Lihat Struktur Kepengurusan</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
