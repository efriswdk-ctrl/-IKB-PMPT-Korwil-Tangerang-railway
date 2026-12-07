<?php
session_start();
require_once '../config/db.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect(BASE_URL . 'login.php');
}

// Stats
$stats = [
    'kegiatan' => $conn->query("SELECT COUNT(*) c FROM kegiatan")->fetch_assoc()['c'],
    'galeri'   => $conn->query("SELECT COUNT(*) c FROM galeri")->fetch_assoc()['c'],
    'pengurus' => $conn->query("SELECT COUNT(*) c FROM pengurus WHERE aktif=1")->fetch_assoc()['c'],
    'users'    => $conn->query("SELECT COUNT(*) c FROM users WHERE role='user'")->fetch_assoc()['c'],
    'pesan'    => $conn->query("SELECT COUNT(*) c FROM pesan WHERE dibaca=0")->fetch_assoc()['c'],
];

$page_title = 'Utama';

$kegiatan_terbaru = $conn->query("SELECT * FROM kegiatan ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$pesan_terbaru    = $conn->query("SELECT * FROM pesan ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

include 'partials/sidebar.php';
?>

<div class="admin-content">
    <?php include 'partials/topbar.php'; ?>
    
    <div class="p-4">
        <!-- Welcome -->
        <div class="mb-4">
            <h4 class="fw-bold text-dark">Utama</h4>
            <p class="text-muted">Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>! 
            Panel pengelolaan website IKB-PMPT Tangerang.</p>
        </div>
        
        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card bg-gradient-green">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="number"><?= $stats['kegiatan'] ?></div>
                            <div class="label">Total Artikel</div>
                        </div>
                        <i class="fas fa-newspaper icon"></i>
                    </div>
                    <a href="kegiatan.php" class="btn btn-sm btn-light mt-2 w-100 fw-semibold">Artikel</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card bg-gradient-orange">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="number"><?= $stats['galeri'] ?></div>
                            <div class="label">Total Galeri</div>
                        </div>
                        <i class="fas fa-images icon"></i>
                    </div>
                    <a href="galeri.php" class="btn btn-sm btn-light mt-2 w-100 fw-semibold">Galeri</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card bg-gradient-blue">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="number"><?= $stats['pengurus'] ?></div>
                            <div class="label">Total Pengurus</div>
                        </div>
                        <i class="fas fa-users icon"></i>
                    </div>
                    <a href="tentang-kami.php?tab=pengurus" class="btn btn-sm btn-light mt-2 w-100 fw-semibold">Pengurus</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card bg-gradient-purple">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="number"><?= $stats['pesan'] ?></div>
                            <div class="label">Pesan Kontak</div>
                        </div>
                        <i class="fas fa-envelope icon"></i>
                    </div>
                    <a href="pesan.php" class="btn btn-sm btn-light mt-2 w-100 fw-semibold">Kontak</a>
                </div>
            </div>
        </div>
        
        <!-- Recent Data -->
        <div class="row g-4">
            <!-- Kegiatan Terbaru -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="fas fa-calendar-alt text-success me-2"></i>Kegiatan Terbaru</h6>
                        <a href="kegiatan.php" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4">Kegiatan</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kegiatan_terbaru as $k): ?>
                                    <tr>
                                        <td class="px-4 fw-semibold small"><?= htmlspecialchars(substr($k['judul'], 0, 40)) ?>...</td>
                                        <td class="small text-muted"><?= formatTanggal($k['tanggal']) ?></td>
                                        <td><span class="badge-<?= $k['status'] ?>"><?= ucfirst($k['status']) ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pesan Terbaru -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="fas fa-envelope text-primary me-2"></i>Pesan Terbaru</h6>
                        <a href="pesan.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($pesan_terbaru)): ?>
                        <p class="text-muted text-center small py-3">Belum ada pesan masuk.</p>
                        <?php else: ?>
                        <?php foreach ($pesan_terbaru as $p): ?>
                        <div class="d-flex align-items-start gap-3 mb-3 pb-3 border-bottom">
                            <div style="width:40px;height:40px;background:#e8f5e9;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas fa-user text-success small"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <strong class="small"><?= htmlspecialchars($p['nama']) ?></strong>
                                    <?php if (!$p['dibaca']): ?><span class="badge bg-danger" style="font-size:0.65rem;">Baru</span><?php endif; ?>
                                </div>
                                <p class="text-muted small mb-0"><?= htmlspecialchars(substr($p['pesan'], 0, 60)) ?>...</p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="row g-3 mt-2">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="kegiatan.php?action=add" class="btn btn-success btn-sm"><i class="fas fa-plus me-1"></i>Tambah Kegiatan</a>
                        <a href="galeri.php?action=add" class="btn btn-warning btn-sm"><i class="fas fa-image me-1"></i>Tambah Galeri</a>
                        <a href="pengurus.php?action=add" class="btn btn-info btn-sm text-white"><i class="fas fa-user-plus me-1"></i>Tambah Pengurus</a>
                        <a href="pengumuman.php?action=add" class="btn btn-secondary btn-sm"><i class="fas fa-bullhorn me-1"></i>Tambah Pengumuman</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer_admin.php'; ?>
