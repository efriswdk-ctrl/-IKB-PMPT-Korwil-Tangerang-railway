<?php
session_start();
require_once '../config/db.php';
if (!isLoggedIn() || !isAdmin()) redirect(BASE_URL . 'login.php');

$page_title = 'Kelola Pengumuman';
$msg = '';

// Tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    $judul   = trim($_POST['judul']);
    $isi     = trim($_POST['isi']);
    $tanggal = $_POST['tanggal'];
    $status  = $_POST['status'];
    $stmt = $conn->prepare("INSERT INTO pengumuman (judul, isi, tanggal, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $judul, $isi, $tanggal, $status);
    $stmt->execute();
    $msg = '<div class="alert alert-success rounded-3">Pengumuman berhasil ditambahkan!</div>';
}

// Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'edit') {
    $id      = (int)$_POST['id'];
    $judul   = trim($_POST['judul']);
    $isi     = trim($_POST['isi']);
    $tanggal = $_POST['tanggal'];
    $status  = $_POST['status'];
    $stmt = $conn->prepare("UPDATE pengumuman SET judul=?, isi=?, tanggal=?, status=? WHERE id=?");
    $stmt->bind_param('ssssi', $judul, $isi, $tanggal, $status, $id);
    $stmt->execute();
    $msg = '<div class="alert alert-success rounded-3">Pengumuman berhasil diperbarui!</div>';
}

// Hapus
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM pengumuman WHERE id=".(int)$_GET['delete']);
    $msg = '<div class="alert alert-success rounded-3">Pengumuman berhasil dihapus!</div>';
}

$edit_data = isset($_GET['edit']) ? $conn->query("SELECT * FROM pengumuman WHERE id=".(int)$_GET['edit'])->fetch_assoc() : null;
$action = $_GET['action'] ?? 'list';
$list = $conn->query("SELECT * FROM pengumuman ORDER BY tanggal DESC")->fetch_all(MYSQLI_ASSOC);

include 'partials/sidebar.php';
?>

<div class="admin-content">
    <?php include 'partials/topbar.php'; ?>
    <div class="p-4">
        <?= $msg ?>
        
        <?php if ($action === 'add' || $edit_data): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold"><i class="fas fa-bullhorn text-secondary me-2"></i>
                    <?= $edit_data ? 'Edit Pengumuman' : 'Tambah Pengumuman' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="action" value="<?= $edit_data ? 'edit' : 'add' ?>">
                    <?php if ($edit_data): ?><input type="hidden" name="id" value="<?= $edit_data['id'] ?>"><?php endif; ?>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Judul Pengumuman</label>
                            <input type="text" name="judul" class="form-control" required value="<?= htmlspecialchars($edit_data['judul'] ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= $edit_data['tanggal'] ?? date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif" <?= ($edit_data['status'] ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="nonaktif" <?= ($edit_data['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Isi Pengumuman</label>
                            <textarea name="isi" class="form-control" rows="4"><?= htmlspecialchars($edit_data['isi'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-secondary">Simpan</button>
                            <a href="pengumuman.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="fas fa-bullhorn me-2"></i>Daftar Pengumuman</h6>
                <a href="?action=add" class="btn btn-secondary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-secondary">
                            <tr>
                                <th class="px-4">No</th>
                                <th>Judul</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($list as $i => $item): ?>
                            <tr>
                                <td class="px-4"><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($item['judul']) ?></td>
                                <td class="small text-muted"><?= formatTanggal($item['tanggal']) ?></td>
                                <td><span class="badge-<?= $item['status'] ?>"><?= ucfirst($item['status']) ?></span></td>
                                <td class="text-center">
                                    <a href="?edit=<?= $item['id'] ?>" class="btn btn-warning btn-sm me-1"><i class="fas fa-edit"></i></a>
                                    <a href="?delete=<?= $item['id'] ?>" class="btn btn-danger btn-sm btn-delete"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer_admin.php'; ?>
