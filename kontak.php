<?php
session_start();
require_once '../config/db.php';
if (!isLoggedIn() || !isAdmin()) redirect(BASE_URL . 'login.php');

$page_title = 'Kontak';
$msg = '';

// Tandai dibaca
if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    $conn->query("UPDATE pesan SET dibaca=1 WHERE id=$id");
    redirect(BASE_URL . 'admin/kontak.php');
}

// Hapus
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM pesan WHERE id=$id");
    $msg = '<div class="alert alert-success rounded-3"><i class="fas fa-check-circle me-2"></i>Pesan berhasil dihapus!</div>';
}

$pesan_list = $conn->query("SELECT * FROM pesan ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

include 'partials/sidebar.php';
?>

<div class="admin-content">
    <?php include 'partials/topbar.php'; ?>
    <div class="p-4">
        <?= $msg ?>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Kontak</h4>
                <p class="text-muted small mb-0">Daftar pesan masuk dan aspirasi melalui formulir kontak</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold mb-0"><i class="fas fa-envelope text-primary me-2"></i>Daftar Pesan Kontak (<?= count($pesan_list) ?>)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="px-4">No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Subjek</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pesan_list)): ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada pesan masuk</td></tr>
                            <?php else: ?>
                            <?php foreach ($pesan_list as $i => $p): ?>
                            <tr class="<?= !$p['dibaca'] ? 'table-warning' : '' ?>">
                                <td class="px-4"><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($p['nama']) ?></td>
                                <td class="small text-muted"><?= htmlspecialchars($p['email']) ?></td>
                                <td class="small"><?= htmlspecialchars($p['subjek'] ?? '-') ?></td>
                                <td class="small" style="max-width:200px;">
                                    <div class="text-truncate" style="max-width:200px;"><?= htmlspecialchars($p['pesan']) ?></div>
                                </td>
                                <td class="small text-muted"><?= date('d M Y H:i', strtotime($p['created_at'])) ?></td>
                                <td>
                                    <?php if (!$p['dibaca']): ?>
                                    <span class="badge bg-warning text-dark">Baru</span>
                                    <?php else: ?>
                                    <span class="badge bg-light text-muted">Dibaca</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!$p['dibaca']): ?>
                                    <a href="?read=<?= $p['id'] ?>" class="btn btn-success btn-sm me-1" title="Tandai Dibaca">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <?php endif; ?>
                                    <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer_admin.php'; ?>
