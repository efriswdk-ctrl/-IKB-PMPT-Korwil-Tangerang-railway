<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($is_https)): ?>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <?php endif; ?>
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>Admin IKB-PMPT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body style="font-family:'Poppins',sans-serif;background:#f0f2f5;">

<!-- Sidebar -->
<div class="admin-sidebar">
    <div class="sidebar-brand">
        <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo">
        <h6>IKB-PMPT</h6>
        <small>Panel Admin</small>
    </div>
    
    <nav class="sidebar-nav">
        <div class="sidebar-section">Menu Utama</div>
        <a href="<?= BASE_URL ?>admin/" class="<?= basename($_SERVER['PHP_SELF'])==='index.php'&&strpos($_SERVER['REQUEST_URI'],'/admin/')!==false ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Utama
        </a>
        <a href="<?= BASE_URL ?>admin/tentang-kami.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['tentang-kami.php', 'profil.php', 'sejarah.php', 'pengurus.php']) ? 'active' : '' ?>">
            <i class="fas fa-info-circle"></i> Tentang Kami
        </a>
        <a href="<?= BASE_URL ?>admin/kegiatan.php" class="<?= basename($_SERVER['PHP_SELF'])==='kegiatan.php' ? 'active' : '' ?>">
            <i class="fas fa-newspaper"></i> Artikel
        </a>
        <a href="<?= BASE_URL ?>admin/galeri.php" class="<?= basename($_SERVER['PHP_SELF'])==='galeri.php' ? 'active' : '' ?>">
            <i class="fas fa-images"></i> Galeri
        </a>
        <a href="<?= BASE_URL ?>admin/kontak.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['kontak.php', 'pesan.php']) ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Kontak
            <?php 
            global $conn;
            $unread = $conn->query("SELECT COUNT(*) c FROM pesan WHERE dibaca=0")->fetch_assoc()['c'];
            if ($unread > 0): ?>
            <span class="badge bg-danger ms-auto"><?= $unread ?></span>
            <?php endif; ?>
        </a>
        
        <div class="sidebar-section">Pengguna</div>
        <a href="<?= BASE_URL ?>admin/users.php" class="<?= basename($_SERVER['PHP_SELF'])==='users.php' ? 'active' : '' ?>">
            <i class="fas fa-user-cog"></i> User
        </a>
        
        <div class="sidebar-section">Akun</div>
        <a href="<?= BASE_URL ?>logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>
