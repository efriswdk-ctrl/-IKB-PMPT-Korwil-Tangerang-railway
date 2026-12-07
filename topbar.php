<div class="admin-topbar">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-success btn-sm d-md-none" id="sidebarToggle" type="button" title="Buka Menu">
            <i class="fas fa-bars"></i>
        </button>
        <span class="fw-semibold text-dark"><?= $page_title ?? 'Beranda' ?></span>
        <small class="text-muted d-none d-sm-inline">&mdash; IKB-PMPT Admin Panel</small>
    </div>
    <div class="d-flex align-items-center gap-2 gap-sm-3">
        <span class="text-muted small d-none d-sm-inline"><i class="fas fa-user-circle me-1 text-success"></i><?= htmlspecialchars($_SESSION['nama']) ?></span>
        <span class="badge bg-success">Admin</span>
        <a href="<?= BASE_URL ?>logout.php" class="btn btn-danger btn-sm px-2 px-sm-3">
            <i class="fas fa-sign-out-alt me-1"></i><span class="d-none d-sm-inline">Logout</span>
        </a>
    </div>
</div>
