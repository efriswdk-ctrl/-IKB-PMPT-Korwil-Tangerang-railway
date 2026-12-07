<?php
session_start();
require_once '../config/db.php';
if (!isLoggedIn() || !isAdmin()) redirect(BASE_URL . 'login.php');

$page_title = 'Galeri';
$msg = '';
$upload_dir = UPLOAD_DIR;

// Tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
    $judul    = trim($_POST['judul']);
    $deskripsi= trim($_POST['deskripsi']);
    $kategori = trim($_POST['kategori']);
    $gambar   = '';
    
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = 'gal_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar);
    }
    
    $stmt = $conn->prepare("INSERT INTO galeri (judul, deskripsi, gambar, kategori) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $judul, $deskripsi, $gambar, $kategori);
    $stmt->execute();
    $msg = '<div class="alert alert-success rounded-3"><i class="fas fa-check-circle me-2"></i>Foto berhasil ditambahkan!</div>';
}

// Hapus
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $row = $conn->query("SELECT gambar FROM galeri WHERE id=$id")->fetch_assoc();
    if ($row['gambar'] && file_exists($upload_dir . $row['gambar'])) unlink($upload_dir . $row['gambar']);
    $conn->query("DELETE FROM galeri WHERE id=$id");
    $msg = '<div class="alert alert-success rounded-3"><i class="fas fa-check-circle me-2"></i>Foto berhasil dihapus!</div>';
}

$action = $_GET['action'] ?? 'list';
$galeri_list = $conn->query("SELECT * FROM galeri ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

include 'partials/sidebar.php';
?>

<div class="admin-content">
    <?php include 'partials/topbar.php'; ?>
    
    <div class="p-4">
        <?= $msg ?>
        
        <?php if ($action === 'add'): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold"><i class="fas fa-plus text-warning me-2"></i>Tambah Foto Galeri</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Judul Foto <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="umum">Umum</option>
                                <option value="kegiatan">Kegiatan</option>
                                <option value="mubes">MUBES</option>
                                <option value="sosial">Sosial</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Upload Foto <span class="text-danger">*</span></label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" required data-preview="previewImg">
                            <img id="previewImg" src="" style="display:none;max-height:200px;border-radius:8px;margin-top:10px;" alt="">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-warning">Upload Foto</button>
                            <a href="galeri.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Grid Galeri -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="fas fa-images text-warning me-2"></i>Daftar Foto (<?= count($galeri_list) ?>)</h6>
                <a href="?action=add" class="btn btn-warning btn-sm"><i class="fas fa-plus me-1"></i>Tambah Foto</a>
            </div>
            <div class="card-body p-4">
                <?php if (empty($galeri_list)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-images fa-4x opacity-25 mb-3"></i>
                    <p>Belum ada foto di galeri.</p>
                </div>
                <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($galeri_list as $g): ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                            <?php if (file_exists($upload_dir . $g['gambar'])): ?>
                            <img src="<?= BASE_URL ?>assets/img/uploads/<?= htmlspecialchars($g['gambar']) ?>" 
                                 alt="<?= htmlspecialchars($g['judul']) ?>"
                                 style="height:150px;object-fit:cover;width:100%;">
                            <?php else: ?>
                            <div style="height:150px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-image fa-2x text-muted"></i>
                            </div>
                            <?php endif; ?>
                            <div class="p-2">
                                <p class="small fw-semibold mb-1 text-truncate"><?= htmlspecialchars($g['judul']) ?></p>
                                <span class="badge bg-light text-secondary" style="font-size:0.7rem;"><?= $g['kategori'] ?></span>
                                <a href="?delete=<?= $g['id'] ?>" class="btn btn-danger btn-sm float-end btn-delete" style="padding:2px 8px;">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer_admin.php'; ?>
