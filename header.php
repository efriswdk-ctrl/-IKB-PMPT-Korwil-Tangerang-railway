<?php
require_once __DIR__ . '/site_info.php';
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$menu_tentang   = ['profil', 'sejarah', 'ad-art', 'pengurus', 'tentang-kami'];
$menu_artikel   = ['artikel', 'artikel-detail', 'kegiatan'];
$menu_galeri    = ['galeri', 'galeri-detail'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($is_https)): ?>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <?php endif; ?>
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - ' : '' ?><?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/public.css?v=<?= @filemtime(__DIR__ . '/../assets/css/public.css') ?>" rel="stylesheet">
    <link rel="manifest" href="<?= BASE_URL ?>manifest.json">
    <meta name="theme-color" content="#2E7D32">
    <link rel="icon" href="<?= BASE_URL ?>assets/img/logo.ico">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>assets/img/logo.png">
</head>
<body class="site-public">

<nav class="navbar navbar-expand-lg site-nav sticky-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>" aria-label="IKB-PMPT Korwil Tangerang">
            <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo IKB-PMPT" class="nav-logo">
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
            <i class="fas fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'index' ? 'active' : '' ?>" href="<?= BASE_URL ?>">Utama</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= in_array($current_page, $menu_tentang) ? 'active' : '' ?>" href="<?= BASE_URL ?>profil.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">Tentang Kami</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item <?= in_array($current_page, ['profil','sejarah','tentang-kami']) ? 'active' : '' ?>" href="<?= BASE_URL ?>profil.php">Sejarah</a></li>
                        <li><a class="dropdown-item <?= $current_page === 'pengurus' ? 'active' : '' ?>" href="<?= BASE_URL ?>pengurus.php">Struktur Pengurus</a></li>
                        <li><a class="dropdown-item <?= $current_page === 'ad-art' ? 'active' : '' ?>" href="<?= BASE_URL ?>ad-art.php">Anggaran Dasar dan Anggaran Rumah Tangga (AD/ART)</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= in_array($current_page, $menu_artikel) ? 'active' : '' ?>" href="<?= BASE_URL ?>artikel.php">Artikel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= in_array($current_page, $menu_galeri) ? 'active' : '' ?>" href="<?= BASE_URL ?>galeri.php">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'kontak' ? 'active' : '' ?>" href="<?= BASE_URL ?>kontak.php">Kontak</a>
                </li>
            </ul>

            <div class="nav-actions d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <button type="button" class="btn btn-sm btn-nav-outline" data-bs-toggle="modal" data-bs-target="#modalInstallApp" onclick="openInstallModal()" title="Pasang aplikasi di HP &amp; desktop">
                    <i class="fas fa-download me-1"></i> Aplikasi
                </button>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                    <a href="<?= BASE_URL ?>admin/" class="btn btn-sm btn-nav-solid"><i class="fas fa-cog me-1"></i> Admin</a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>logout.php" class="btn btn-sm btn-nav-outline"><i class="fas fa-sign-out-alt me-1"></i> Keluar</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>login.php" class="btn btn-sm btn-nav-solid">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
