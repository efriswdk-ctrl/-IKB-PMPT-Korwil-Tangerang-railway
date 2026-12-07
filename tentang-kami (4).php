<?php
session_start();
require_once '../config/db.php';
require_once '../includes/tentang_helper.php';

if (!isLoggedIn() || !isAdmin()) redirect(BASE_URL . 'login.php');

$page_title = 'Tentang Kami';
$msg = '';
$upload_dir = UPLOAD_DIR;
$active_tab = $_GET['tab'] ?? 'sejarah';

// ==============================================================
// 1. HANDLER SEJARAH (UPDATE SEJARAH & CRUD MILESTONE)
// ==============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_sejarah') {
    $active_tab = 'sejarah';
    $judul           = trim($_POST['judul']);
    $konten          = trim($_POST['konten']);
    $tanggal_berdiri = trim($_POST['tanggal_berdiri']);
    $mubes_1         = trim($_POST['mubes_1']);
    $kota_studi      = trim($_POST['kota_studi']);
    $asal_daerah     = trim($_POST['asal_daerah']);

    if (updateSejarahData($conn, $judul, $konten, $tanggal_berdiri, $mubes_1, $kota_studi, $asal_daerah)) {
        $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                    <i class="fas fa-check-circle me-2"></i>Informasi narasi sejarah berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_milestone') {
    $active_tab = 'sejarah';
    $tahun      = trim($_POST['tahun']);
    $judul_m    = trim($_POST['judul_milestone']);
    $keterangan = trim($_POST['keterangan']);
    $icon       = trim($_POST['icon']) ?: 'fas fa-flag';
    $urutan     = (int)$_POST['urutan'];

    $st = $conn->prepare("INSERT INTO sejarah_milestone (tahun, judul, keterangan, icon, urutan) VALUES (?, ?, ?, ?, ?)");
    if ($st) {
        $st->bind_param('ssssi', $tahun, $judul_m, $keterangan, $icon, $urutan);
        $st->execute();
        $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                    <i class="fas fa-check-circle me-2"></i>Tonggak sejarah (milestone) berhasil ditambahkan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_milestone') {
    $active_tab = 'sejarah';
    $id_m       = (int)$_POST['id_milestone'];
    $tahun      = trim($_POST['tahun']);
    $judul_m    = trim($_POST['judul_milestone']);
    $keterangan = trim($_POST['keterangan']);
    $icon       = trim($_POST['icon']) ?: 'fas fa-flag';
    $urutan     = (int)$_POST['urutan'];

    $st = $conn->prepare("UPDATE sejarah_milestone SET tahun=?, judul=?, keterangan=?, icon=?, urutan=? WHERE id=?");
    if ($st) {
        $st->bind_param('ssssii', $tahun, $judul_m, $keterangan, $icon, $urutan, $id_m);
        $st->execute();
        $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                    <i class="fas fa-check-circle me-2"></i>Tonggak sejarah berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
    }
}

if (isset($_GET['delete_milestone'])) {
    $active_tab = 'sejarah';
    $del_id = (int)$_GET['delete_milestone'];
    $conn->query("DELETE FROM sejarah_milestone WHERE id=$del_id");
    $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                <i class="fas fa-trash-alt me-2"></i>Tonggak sejarah berhasil dihapus!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

// ==============================================================
// 2. HANDLER PENGURUS (CRUD PENGURUS ORGANISASI)
// ==============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_pengurus') {
    $active_tab = 'pengurus';
    $nama    = trim($_POST['nama']);
    $jabatan = trim($_POST['jabatan']);
    $periode = trim($_POST['periode']);
    $urutan  = (int)$_POST['urutan'];
    $foto    = '';
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = 'peng_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto);
    }
    $stmt = $conn->prepare("INSERT INTO pengurus (nama, jabatan, periode, foto, urutan) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('ssssi', $nama, $jabatan, $periode, $foto, $urutan);
    $stmt->execute();
    $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                <i class="fas fa-check-circle me-2"></i>Pengurus baru berhasil ditambahkan!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_pengurus') {
    $active_tab = 'pengurus';
    $id      = (int)$_POST['id_pengurus'];
    $nama    = trim($_POST['nama']);
    $jabatan = trim($_POST['jabatan']);
    $periode = trim($_POST['periode']);
    $urutan  = (int)$_POST['urutan'];
    $aktif   = (int)$_POST['aktif'];
    $old     = $conn->query("SELECT foto FROM pengurus WHERE id=$id")->fetch_assoc();
    $foto    = $old['foto'] ?? '';
    if (!empty($_FILES['foto']['name'])) {
        if ($foto && file_exists($upload_dir . $foto)) unlink($upload_dir . $foto);
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = 'peng_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto);
    }
    $stmt = $conn->prepare("UPDATE pengurus SET nama=?, jabatan=?, periode=?, foto=?, urutan=?, aktif=? WHERE id=?");
    $stmt->bind_param('ssssiis', $nama, $jabatan, $periode, $foto, $urutan, $aktif, $id);
    $stmt->execute();
    $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                <i class="fas fa-check-circle me-2"></i>Data pengurus berhasil diperbarui!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

if (isset($_GET['delete_pengurus'])) {
    $active_tab = 'pengurus';
    $id = (int)$_GET['delete_pengurus'];
    $row = $conn->query("SELECT foto FROM pengurus WHERE id=$id")->fetch_assoc();
    if ($row && $row['foto'] && file_exists($upload_dir . $row['foto'])) unlink($upload_dir . $row['foto']);
    $conn->query("DELETE FROM pengurus WHERE id=$id");
    $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                <i class="fas fa-trash-alt me-2"></i>Pengurus berhasil dihapus!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

// ==============================================================
// 3. HANDLER AD/ART & VISI MISI
// ==============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_visi_misi') {
    $active_tab = 'adart';
    $visi        = trim($_POST['visi']);
    $misi_raw    = trim($_POST['misi']);
    $dasar_hukum = trim($_POST['dasar_hukum']);
    $misi_lines  = array_filter(array_map('trim', explode("\n", $misi_raw)));

    if (updateProfilVisiMisi($conn, $visi, array_values($misi_lines), $dasar_hukum)) {
        $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                    <i class="fas fa-check-circle me-2"></i>Visi, Misi, dan Dasar Hukum berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_adart') {
    $active_tab = 'adart';
    $bab    = trim($_POST['bab']);
    $isi    = trim($_POST['isi']);
    $urutan = (int)$_POST['urutan'];
    $aktif  = isset($_POST['aktif']) ? 1 : 0;

    $st = $conn->prepare("INSERT INTO adart (bab, isi, urutan, aktif) VALUES (?, ?, ?, ?)");
    if ($st) {
        $st->bind_param('ssii', $bab, $isi, $urutan, $aktif);
        $st->execute();
        $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                    <i class="fas fa-check-circle me-2"></i>Bab AD/ART baru berhasil ditambahkan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_adart') {
    $active_tab = 'adart';
    $id_ad  = (int)$_POST['id_adart'];
    $bab    = trim($_POST['bab']);
    $isi    = trim($_POST['isi']);
    $urutan = (int)$_POST['urutan'];
    $aktif  = isset($_POST['aktif']) ? 1 : 0;

    $st = $conn->prepare("UPDATE adart SET bab=?, isi=?, urutan=?, aktif=? WHERE id=?");
    if ($st) {
        $st->bind_param('ssiii', $bab, $isi, $urutan, $aktif, $id_ad);
        $st->execute();
        $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                    <i class="fas fa-check-circle me-2"></i>Bab AD/ART berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
    }
}

if (isset($_GET['delete_adart'])) {
    $active_tab = 'adart';
    $del_id = (int)$_GET['delete_adart'];
    $conn->query("DELETE FROM adart WHERE id=$del_id");
    $msg = '<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                <i class="fas fa-trash-alt me-2"></i>Bab AD/ART berhasil dihapus!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

// Fetch Data Terkini
$sejarah_data = getSejarahData($conn);
$milestones   = getSejarahMilestones($conn);
$pengurus_list = $conn->query("SELECT * FROM pengurus ORDER BY urutan ASC")->fetch_all(MYSQLI_ASSOC);
$profil_data  = getProfilData($conn);
$adart_list   = getAdArtList($conn, false);

// Data Edit Milestone
$edit_milestone_data = null;
if (isset($_GET['edit_milestone'])) {
    $active_tab = 'sejarah';
    $em_id = (int)$_GET['edit_milestone'];
    $res_em = $conn->query("SELECT * FROM sejarah_milestone WHERE id=$em_id LIMIT 1");
    if ($res_em) $edit_milestone_data = $res_em->fetch_assoc();
}

// Data Edit Pengurus
$edit_pengurus_data = null;
if (isset($_GET['edit_pengurus'])) {
    $active_tab = 'pengurus';
    $ep_id = (int)$_GET['edit_pengurus'];
    $res_ep = $conn->query("SELECT * FROM pengurus WHERE id=$ep_id LIMIT 1");
    if ($res_ep) $edit_pengurus_data = $res_ep->fetch_assoc();
}

// Data Edit AD/ART
$edit_adart_data = null;
if (isset($_GET['edit_adart'])) {
    $active_tab = 'adart';
    $ea_id = (int)$_GET['edit_adart'];
    $res_ea = $conn->query("SELECT * FROM adart WHERE id=$ea_id LIMIT 1");
    if ($res_ea) $edit_adart_data = $res_ea->fetch_assoc();
}

include 'partials/sidebar.php';
?>

<div class="admin-content">
    <?php include 'partials/topbar.php'; ?>
    <div class="p-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold text-dark mb-1">Tentang Kami</h4>
                <p class="text-muted small mb-0">Kelola seluruh fitur informasi organisasi (1. Sejarah, 2. Struktur Kepengurusan, dan 3. AD/ART).</p>
            </div>
            <div>
                <a href="<?= BASE_URL ?>tentang-kami.php" target="_blank" class="btn btn-outline-success rounded-pill px-3 shadow-sm">
                    <i class="fas fa-external-link-alt me-1"></i> Lihat Halaman Pengunjung
                </a>
            </div>
        </div>

        <?= $msg ?>

        <!-- NAV TABS: FITUR-FITUR DI DALAM MENU TENTANG KAMI -->
        <div class="card border-0 shadow-sm rounded-4 p-2 mb-4 bg-white">
            <ul class="nav nav-pills nav-fill gap-2 p-1" id="tentangTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link rounded-3 fw-semibold py-2 <?= $active_tab === 'sejarah' ? 'active bg-success text-white' : 'text-dark' ?>" 
                       href="tentang-kami.php?tab=sejarah">
                        <i class="fas fa-history me-2"></i>1. Sejarah
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link rounded-3 fw-semibold py-2 <?= $active_tab === 'pengurus' ? 'active bg-primary text-white' : 'text-dark' ?>" 
                       href="tentang-kami.php?tab=pengurus">
                        <i class="fas fa-users me-2"></i>2. Struktur Kepengurusan
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link rounded-3 fw-semibold py-2 <?= $active_tab === 'adart' ? 'active bg-warning text-dark' : 'text-dark' ?>" 
                       href="tentang-kami.php?tab=adart">
                        <i class="fas fa-book-open me-2"></i>3. AD/ART
                    </a>
                </li>
            </ul>
        </div>

        <!-- ============================================================== -->
        <!-- TAB 1: SEJARAH                                                 -->
        <!-- ============================================================== -->
        <?php if ($active_tab === 'sejarah'): ?>
        <div class="tab-pane fade show active">
            <!-- Form Narasi Sejarah -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="fas fa-edit text-success me-2"></i>Latar Belakang &amp; Sejarah Pendirian Organisasi
                    </h5>
                    <span class="badge bg-success bg-opacity-15 text-success rounded-pill px-3 py-2">Melihat Tampilan Sejarah</span>
                </div>
                <form method="POST" action="tentang-kami.php?tab=sejarah">
                    <input type="hidden" name="action" value="update_sejarah">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Judul Bagian Sejarah</label>
                            <input type="text" name="judul" class="form-control rounded-3" value="<?= htmlspecialchars($sejarah_data['judul']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Tanggal Berdiri Resmi</label>
                            <input type="text" name="tanggal_berdiri" class="form-control rounded-3" value="<?= htmlspecialchars($sejarah_data['tanggal_berdiri']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small">Musyawarah Besar Ke-1 (MUBES I)</label>
                            <input type="text" name="mubes_1" class="form-control rounded-3" value="<?= htmlspecialchars($sejarah_data['mubes_1']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small">Wilayah Koordinasi (Korwil)</label>
                            <input type="text" name="kota_studi" class="form-control rounded-3" value="<?= htmlspecialchars($sejarah_data['kota_studi']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small">Asal Daerah Mahasiswa</label>
                            <input type="text" name="asal_daerah" class="form-control rounded-3" value="<?= htmlspecialchars($sejarah_data['asal_daerah']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark small">Isi Lengkap Latar Belakang Sejarah (Semua Paragraf Terlihat Penuh)</label>
                            <textarea name="konten" class="form-control rounded-3 auto-expand" rows="12" style="min-height: 260px; line-height: 1.8; font-size: 0.95rem;" required><?= htmlspecialchars($sejarah_data['konten']) ?></textarea>
                            <small class="text-muted">Kotak teks di atas otomatis memanjang agar seluruh narasi sejarah terbaca penuh tanpa terpotong.</small>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success fw-bold px-4 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan Sejarah
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Form Edit Milestone jika dipilih -->
            <?php if ($edit_milestone_data): ?>
            <div class="card bg-warning bg-opacity-10 border border-warning rounded-4 p-3 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-dark mb-0"><i class="fas fa-edit me-1 text-warning"></i> Edit Tonggak Sejarah: <?= htmlspecialchars($edit_milestone_data['tahun']) ?></h6>
                    <a href="tentang-kami.php?tab=sejarah" class="btn btn-outline-secondary btn-sm rounded-pill">Batal</a>
                </div>
                <form method="POST" action="tentang-kami.php?tab=sejarah">
                    <input type="hidden" name="action" value="edit_milestone">
                    <input type="hidden" name="id_milestone" value="<?= $edit_milestone_data['id'] ?>">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Tahun / Tanggal</label>
                            <input type="text" name="tahun" class="form-control rounded-3" value="<?= htmlspecialchars($edit_milestone_data['tahun']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nama / Judul Peristiwa</label>
                            <input type="text" name="judul_milestone" class="form-control rounded-3" value="<?= htmlspecialchars($edit_milestone_data['judul']) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Keterangan Singkat</label>
                            <input type="text" name="keterangan" class="form-control rounded-3" value="<?= htmlspecialchars($edit_milestone_data['keterangan']) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Urutan</label>
                            <input type="number" name="urutan" class="form-control rounded-3" value="<?= htmlspecialchars($edit_milestone_data['urutan']) ?>" required>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4 btn-sm">
                                <i class="fas fa-check me-1"></i> Simpan Perubahan Milestone
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <!-- CRUD Tonggak Sejarah / Milestones -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fas fa-history text-success me-2"></i>Tonggak Peristiwa (Milestones Linimasa)
                        </h5>
                        <small class="text-muted">Daftar peristiwa penting dalam sejarah berdirinya IKB-PMPT (Teks Terlihat Jelas &amp; Nyata)</small>
                    </div>
                    <button type="button" class="btn btn-success rounded-pill px-3 shadow-sm btn-sm" data-bs-toggle="collapse" data-bs-target="#formTambahMilestone">
                        <i class="fas fa-plus me-1"></i> Tambah Peristiwa
                    </button>
                </div>

                <!-- Form Tambah Milestone -->
                <div class="collapse mb-4" id="formTambahMilestone">
                    <div class="card bg-light border-0 rounded-4 p-3 mb-3">
                        <h6 class="fw-bold text-success mb-3"><i class="fas fa-plus-circle me-1"></i> Form Tambah Tonggak Sejarah Baru</h6>
                        <form method="POST" action="tentang-kami.php?tab=sejarah">
                            <input type="hidden" name="action" value="add_milestone">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Tahun / Tanggal</label>
                                    <input type="text" name="tahun" class="form-control rounded-3" placeholder="Contoh: Tahun 2015 / 12 Maret 2018" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Nama / Judul Peristiwa</label>
                                    <input type="text" name="judul_milestone" class="form-control rounded-3" placeholder="Contoh: MUBES I di Lagrikola" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Keterangan Singkat</label>
                                    <input type="text" name="keterangan" class="form-control rounded-3" placeholder="Contoh: Pembentukan kepengurusan pertama">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Urutan</label>
                                    <input type="number" name="urutan" class="form-control rounded-3" value="<?= count($milestones) + 1 ?>" required>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-success rounded-pill px-4 btn-sm">
                                        <i class="fas fa-plus me-1"></i> Tambah ke Linimasa
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Milestone (Teks Tahun Terlihat Terang & Nyata) -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px;">Urutan</th>
                                <th style="width: 180px;">Tahun / Tanggal</th>
                                <th>Judul Peristiwa</th>
                                <th>Keterangan</th>
                                <th style="width: 140px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($milestones as $m): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark border"><?= $m['urutan'] ?></span></td>
                                <td>
                                    <!-- Badge dengan teks kontras tinggi, selalu terbaca jelas -->
                                    <span class="badge border px-3 py-2 fw-bold shadow-sm d-inline-block text-start" style="background:#e8f5e9; color:#1b5e20 !important; font-size: 0.85rem; border-color:#a5d6a7 !important;">
                                        <i class="fas fa-calendar-alt text-success me-1"></i> <?= htmlspecialchars($m['tahun']) ?>
                                    </span>
                                </td>
                                <td><strong class="text-dark"><?= htmlspecialchars($m['judul']) ?></strong></td>
                                <td><span class="text-muted small"><?= htmlspecialchars($m['keterangan']) ?></span></td>
                                <td class="text-center">
                                    <a href="tentang-kami.php?tab=sejarah&edit_milestone=<?= $m['id'] ?>" class="btn btn-sm btn-outline-warning rounded-pill px-2" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="tentang-kami.php?tab=sejarah&delete_milestone=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 ms-1" onclick="return confirm('Hapus peristiwa ini?');" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ============================================================== -->
        <!-- TAB 2: STRUKTUR KEPENGURUSAN                                   -->
        <!-- ============================================================== -->
        <?php if ($active_tab === 'pengurus'): ?>
        <div class="tab-pane fade show active">
            <!-- Form Edit Pengurus jika dipilih -->
            <?php if ($edit_pengurus_data): ?>
            <div class="card bg-warning bg-opacity-10 border border-warning rounded-4 p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-edit text-warning me-2"></i>Edit Pengurus: <?= htmlspecialchars($edit_pengurus_data['nama']) ?></h5>
                    <a href="tentang-kami.php?tab=pengurus" class="btn btn-outline-secondary btn-sm rounded-pill">Batal</a>
                </div>
                <form method="POST" action="tentang-kami.php?tab=pengurus" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit_pengurus">
                    <input type="hidden" name="id_pengurus" value="<?= $edit_pengurus_data['id'] ?>">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control rounded-3" value="<?= htmlspecialchars($edit_pengurus_data['nama']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jabatan</label>
                            <input type="text" name="jabatan" class="form-control rounded-3" value="<?= htmlspecialchars($edit_pengurus_data['jabatan']) ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Periode</label>
                            <input type="text" name="periode" class="form-control rounded-3" value="<?= htmlspecialchars($edit_pengurus_data['periode']) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Urutan</label>
                            <input type="number" name="urutan" class="form-control rounded-3" value="<?= htmlspecialchars($edit_pengurus_data['urutan']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ganti Foto (Biarkan kosong jika tidak diganti)</label>
                            <input type="file" name="foto" class="form-control rounded-3" accept="image/*">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktifPengurus" <?= $edit_pengurus_data['aktif'] ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="aktifPengurus">Status Aktif</label>
                            </div>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4">
                                <i class="fas fa-check me-1"></i> Simpan Perubahan Pengurus
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <!-- CRUD Personalia Pengurus -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fas fa-users text-primary me-2"></i>Personalia Struktur Kepengurusan BPH
                        </h5>
                        <small class="text-muted">Kelola nama, jabatan, urutan bagan, serta foto personil kepengurusan IKB-PMPT</small>
                    </div>
                    <button type="button" class="btn btn-primary rounded-pill px-3 shadow-sm btn-sm" data-bs-toggle="collapse" data-bs-target="#formTambahPengurus">
                        <i class="fas fa-user-plus me-1"></i> Tambah Pengurus Baru
                    </button>
                </div>

                <!-- Form Tambah Pengurus -->
                <div class="collapse mb-4" id="formTambahPengurus">
                    <div class="card bg-light border-0 rounded-4 p-3 mb-3">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-user-plus me-1"></i> Form Tambah Pengurus Baru</h6>
                        <form method="POST" action="tentang-kami.php?tab=pengurus" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="add_pengurus">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control rounded-3" placeholder="Contoh: Agustinus Wandik" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control rounded-3" placeholder="Contoh: Ketua Umum / Sekretaris" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Periode</label>
                                    <input type="text" name="periode" class="form-control rounded-3" placeholder="2024-2025" value="2024-2025">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Urutan Hierarki</label>
                                    <input type="number" name="urutan" class="form-control rounded-3" value="<?= count($pengurus_list) + 1 ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Foto Pengurus</label>
                                    <input type="file" name="foto" class="form-control rounded-3" accept="image/*">
                                </div>
                                <div class="col-md-6 text-end d-flex align-items-end justify-content-end">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                                        <i class="fas fa-plus me-1"></i> Tambahkan Pengurus
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Pengurus -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">Urutan</th>
                                <th style="width: 70px;">Foto</th>
                                <th>Nama Pengurus</th>
                                <th>Jabatan</th>
                                <th>Periode</th>
                                <th style="width: 90px;">Status</th>
                                <th style="width: 140px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pengurus_list)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">Belum ada pengurus di database.</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($pengurus_list as $p): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark border"><?= $p['urutan'] ?></span></td>
                                <td>
                                    <?php if (!empty($p['foto']) && file_exists($upload_dir . $p['foto'])): ?>
                                    <img src="<?= BASE_URL ?>assets/img/uploads/<?= htmlspecialchars($p['foto']) ?>" class="rounded-circle shadow-sm" style="width:40px;height:40px;object-fit:cover;">
                                    <?php else: ?>
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-muted" style="width:40px;height:40px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td><strong class="text-dark"><?= htmlspecialchars($p['nama']) ?></strong></td>
                                <td><span class="badge bg-success bg-opacity-10 text-success"><?= htmlspecialchars($p['jabatan']) ?></span></td>
                                <td><small class="text-muted"><?= htmlspecialchars($p['periode']) ?></small></td>
                                <td>
                                    <?php if ($p['aktif']): ?>
                                    <span class="badge bg-success text-white">Aktif</span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="tentang-kami.php?tab=pengurus&edit_pengurus=<?= $p['id'] ?>" class="btn btn-sm btn-outline-warning rounded-pill px-2">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="tentang-kami.php?tab=pengurus&delete_pengurus=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 ms-1" onclick="return confirm('Hapus pengurus ini?');">
                                        <i class="fas fa-trash-alt"></i>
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
        <?php endif; ?>

        <!-- ============================================================== -->
        <!-- TAB 3: AD/ART                                                  -->
        <!-- ============================================================== -->
        <?php if ($active_tab === 'adart'): ?>
        <div class="tab-pane fade show active">
            <!-- Form Visi Misi & Dasar Hukum -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="fas fa-eye text-success me-2"></i>Visi, Misi &amp; Landasan Hukum Organisasi
                    </h5>
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Melihat AD/ART</span>
                </div>
                <form method="POST" action="tentang-kami.php?tab=adart">
                    <input type="hidden" name="action" value="update_visi_misi">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark small">Visi Organisasi (Terlihat Penuh)</label>
                            <textarea name="visi" class="form-control rounded-3 auto-expand" rows="4" style="min-height: 110px; font-size: 0.95rem; line-height: 1.7;" required><?= htmlspecialchars($profil_data['visi']) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark small">Misi Organisasi (Tuliskan satu poin misi per baris &mdash; Terlihat Penuh)</label>
                            <textarea name="misi" class="form-control rounded-3 auto-expand" rows="8" style="min-height: 200px; font-size: 0.95rem; line-height: 1.8;" required><?= htmlspecialchars(implode("\n", $profil_data['misi'])) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark small">Dasar Hukum &amp; Konstitusi MUBES (Terlihat Penuh)</label>
                            <textarea name="dasar_hukum" class="form-control rounded-3 auto-expand" rows="4" style="min-height: 120px; font-size: 0.95rem; line-height: 1.8;" required><?= htmlspecialchars($profil_data['dasar_hukum']) ?></textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success fw-bold px-4 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Visi, Misi &amp; Dasar Hukum
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Form Edit Bab AD/ART jika dipilih -->
            <?php if ($edit_adart_data): ?>
            <div class="card bg-warning bg-opacity-10 border border-warning rounded-4 p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-edit text-warning me-2"></i>Edit: <?= htmlspecialchars($edit_adart_data['bab']) ?></h5>
                    <a href="tentang-kami.php?tab=adart" class="btn btn-outline-secondary btn-sm rounded-pill">Batal</a>
                </div>
                <form method="POST" action="tentang-kami.php?tab=adart">
                    <input type="hidden" name="action" value="edit_adart">
                    <input type="hidden" name="id_adart" value="<?= $edit_adart_data['id'] ?>">
                    <div class="row g-3">
                        <div class="col-md-9">
                            <label class="form-label small fw-semibold">Judul Bab AD/ART</label>
                            <input type="text" name="bab" class="form-control rounded-3" value="<?= htmlspecialchars($edit_adart_data['bab']) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Urutan Bab</label>
                            <input type="number" name="urutan" class="form-control rounded-3" value="<?= htmlspecialchars($edit_adart_data['urutan']) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Isi Butir-Butir Pasal (Terlihat Penuh)</label>
                            <textarea name="isi" class="form-control rounded-3 auto-expand" rows="8" style="min-height: 200px; font-size: 0.95rem; line-height: 1.8;" required><?= htmlspecialchars($edit_adart_data['isi']) ?></textarea>
                        </div>
                        <div class="col-12 d-flex justify-content-between align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="aktif" id="aktifEditAd" <?= $edit_adart_data['aktif'] ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="aktifEditAd">Tampilkan di Halaman Pengunjung (Aktif)</label>
                            </div>
                            <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4">
                                <i class="fas fa-check me-1"></i> Simpan Perubahan Bab
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <!-- CRUD Butir Bab & Pasal AD/ART -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fas fa-file-contract text-warning me-2"></i>Naskah Butir Bab &amp; Pasal AD/ART
                        </h5>
                        <small class="text-muted">Kelola bab dan pasal konstitusi resmi organisasi IKB-PMPT (Semua Teks Terlihat Lengkap)</small>
                    </div>
                    <button type="button" class="btn btn-warning text-dark fw-bold rounded-pill px-3 shadow-sm btn-sm" data-bs-toggle="collapse" data-bs-target="#formTambahAdArt">
                        <i class="fas fa-plus me-1"></i> Tambah Bab AD/ART
                    </button>
                </div>

                <!-- Form Tambah Bab AD/ART -->
                <div class="collapse mb-4" id="formTambahAdArt">
                    <div class="card bg-light border-0 rounded-4 p-3 mb-3">
                        <h6 class="fw-bold text-warning-emphasis mb-3"><i class="fas fa-plus-circle me-1"></i> Form Tambah Bab AD/ART Baru</h6>
                        <form method="POST" action="tentang-kami.php?tab=adart">
                            <input type="hidden" name="action" value="add_adart">
                            <div class="row g-3">
                                <div class="col-md-9">
                                    <label class="form-label small fw-semibold">Judul Bab AD/ART</label>
                                    <input type="text" name="bab" class="form-control rounded-3" placeholder="Contoh: BAB VI: Lambang & Atribut Organisasi" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Urutan</label>
                                    <input type="number" name="urutan" class="form-control rounded-3" value="<?= count($adart_list) + 1 ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Isi Lengkap Pasal-Pasal</label>
                                    <textarea name="isi" class="form-control rounded-3 auto-expand" rows="6" style="min-height: 160px; font-size: 0.95rem; line-height: 1.8;" placeholder="Tuliskan butir pasal di sini..." required></textarea>
                                </div>
                                <div class="col-12 d-flex justify-content-between align-items-center">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="aktif" id="aktifBaruAd" checked>
                                        <label class="form-check-label small" for="aktifBaruAd">Tampilkan (Aktif)</label>
                                    </div>
                                    <button type="submit" class="btn btn-success rounded-pill px-4 btn-sm">
                                        <i class="fas fa-plus me-1"></i> Simpan Bab AD/ART
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Bab AD/ART (Teks Pasal Tampil Lengkap Tanpa Terpotong) -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px;">Urutan</th>
                                <th style="width: 240px;">Judul Bab AD/ART</th>
                                <th>Isi Butir-Butir Pasal</th>
                                <th style="width: 100px;">Status</th>
                                <th style="width: 140px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($adart_list as $b): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark border"><?= $b['urutan'] ?></span></td>
                                <td><strong class="text-dark"><?= htmlspecialchars($b['bab']) ?></strong></td>
                                <td>
                                    <!-- Menampilkan teks lengkap butir pasal tanpa pemotongan (...) -->
                                    <div class="text-muted small" style="line-height: 1.7; word-break: break-word;">
                                        <?= nl2br(htmlspecialchars($b['isi'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($b['aktif']): ?>
                                    <span class="badge bg-success text-white">Aktif</span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="tentang-kami.php?tab=adart&edit_adart=<?= $b['id'] ?>" class="btn btn-sm btn-outline-warning rounded-pill px-2" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="tentang-kami.php?tab=adart&delete_adart=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 ms-1" onclick="return confirm('Hapus Bab AD/ART ini?');" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- Script Otomatis Menyesuaikan Tinggi Kotak Teks agar Semua Teks Terlihat Tanpa Terpotong Scrollbar -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    function autoGrow(element) {
        if (!element) return;
        element.style.height = 'auto';
        element.style.height = (element.scrollHeight + 15) + 'px';
    }

    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(function(textarea) {
        autoGrow(textarea);
        textarea.addEventListener('input', function() {
            autoGrow(this);
        });
    });

    // Jalankan ulang setelah tab aktif berubah atau form dibuka
    window.addEventListener('resize', function() {
        textareas.forEach(function(textarea) {
            autoGrow(textarea);
        });
    });
});
</script>

<?php include 'partials/footer_admin.php'; ?>
