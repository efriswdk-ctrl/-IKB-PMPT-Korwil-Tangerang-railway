<?php
session_start();
require_once '../config/db.php';
if (!isLoggedIn() || !isAdmin()) redirect(BASE_URL . 'login.php');

$page_title = 'Artikel';
$msg = '';

// Upload dir
$upload_dir = UPLOAD_DIR;

// Tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    $judul    = trim($_POST['judul']);
    $deskripsi= trim($_POST['deskripsi']);
    $tanggal  = $_POST['tanggal'];
    $lokasi   = trim($_POST['lokasi']);
    $status   = $_POST['status'];
    $gambar   = '';
    
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = 'keg_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar);
    }
    
    $stmt = $conn->prepare("INSERT INTO kegiatan (judul, deskripsi, tanggal, lokasi, gambar, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssssss', $judul, $deskripsi, $tanggal, $lokasi, $gambar, $status);
    $stmt->execute();
    $msg = '<div class="alert alert-success rounded-3"><i class="fas fa-check-circle me-2"></i>Kegiatan berhasil ditambahkan!</div>';
}

// Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'edit') {
    $id       = (int)$_POST['id'];
    $judul    = trim($_POST['judul']);
    $deskripsi= trim($_POST['deskripsi']);
    $tanggal  = $_POST['tanggal'];
    $lokasi   = trim($_POST['lokasi']);
    $status   = $_POST['status'];
    
    $old = $conn->query("SELECT gambar FROM kegiatan WHERE id=$id")->fetch_assoc();
    $gambar = $old['gambar'];
    
    if (!empty($_FILES['gambar']['name'])) {
        if ($gambar && file_exists($upload_dir . $gambar)) unlink($upload_dir . $gambar);
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = 'keg_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar);
    }
    
    $stmt = $conn->prepare("UPDATE kegiatan SET judul=?, deskripsi=?, tanggal=?, lokasi=?, gambar=?, status=? WHERE id=?");
    $stmt->bind_param('ssssssi', $judul, $deskripsi, $tanggal, $lokasi, $gambar, $status, $id);
    $stmt->execute();
    $msg = '<div class="alert alert-success rounded-3"><i class="fas fa-check-circle me-2"></i>Kegiatan berhasil diperbarui!</div>';
}

// Hapus
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $row = $conn->query("SELECT gambar FROM kegiatan WHERE id=$id")->fetch_assoc();
    if ($row['gambar'] && file_exists($upload_dir . $row['gambar'])) unlink($upload_dir . $row['gambar']);
    $conn->query("DELETE FROM kegiatan WHERE id=$id");
    $msg = '<div class="alert alert-success rounded-3"><i class="fas fa-check-circle me-2"></i>Kegiatan berhasil dihapus!</div>';
}

// Get edit data
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $conn->query("SELECT * FROM kegiatan WHERE id=".(int)$_GET['edit'])->fetch_assoc();
}

$action = $_GET['action'] ?? 'list';
$kegiatan_list = $conn->query("SELECT * FROM kegiatan ORDER BY tanggal DESC")->fetch_all(MYSQLI_ASSOC);

include 'partials/sidebar.php';
?>

<div class="admin-content">
    <?php include 'partials/topbar.php'; ?>
    
    <div class="p-4">
        <?= $msg ?>
        
        <?php if ($action === 'add' || $edit_data): ?>
        <!-- Form Tambah/Edit -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold"><i class="fas fa-<?= $edit_data ? 'edit' : 'plus' ?> text-success me-2"></i>
                    <?= $edit_data ? 'Edit Artikel' : 'Tambah Artikel' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?= $edit_data ? 'edit' : 'add' ?>">
                    <?php if ($edit_data): ?><input type="hidden" name="id" value="<?= $edit_data['id'] ?>"><?php endif; ?>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" required value="<?= htmlspecialchars($edit_data['judul'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= $edit_data['tanggal'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Lokasi kegiatan" value="<?= htmlspecialchars($edit_data['lokasi'] ?? '') ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Foto Artikel</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" data-preview="previewImg">
                            <?php if (!empty($edit_data['gambar'])): ?>
                            <small class="text-muted">Foto saat ini: <?= $edit_data['gambar'] ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif" <?= ($edit_data['status'] ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="nonaktif" <?= ($edit_data['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <img id="previewImg" src="" style="display:none;max-height:150px;border-radius:8px;margin-bottom:8px;" alt="">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Isi Konten Artikel</label>
                            <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-success"><?= $edit_data ? 'Simpan Perubahan' : 'Tambah Artikel' ?></button>
                            <a href="kegiatan.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Tabel Data -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="fas fa-newspaper text-success me-2"></i>Daftar Artikel (<?= count($kegiatan_list) ?>)</h6>
                <a href="?action=add" class="btn btn-success btn-sm"><i class="fas fa-plus me-1"></i>Tambah Artikel</a>
            </div>
            <div class="card-body p-0">
                <div class="px-4 py-3">
                    <input type="text" id="searchTable" class="form-control" placeholder="🔍 Cari artikel...">
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="dataTable">
                        <thead class="table-success">
                            <tr>
                                <th class="px-4">No</th>
                                <th>Judul Artikel</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kegiatan_list as $i => $k): ?>
                            <tr>
                                <td class="px-4"><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($k['judul']) ?></td>
                                <td class="text-muted small"><?= formatTanggal($k['tanggal']) ?></td>
                                <td class="small"><?= htmlspecialchars($k['lokasi'] ?? '-') ?></td>
                                <td><span class="badge-<?= $k['status'] ?>"><?= ucfirst($k['status']) ?></span></td>
                                <td class="text-center">
                                    <a href="?edit=<?= $k['id'] ?>" class="btn btn-warning btn-sm me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete=<?= $k['id'] ?>" class="btn btn-danger btn-sm btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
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
