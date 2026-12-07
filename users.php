<?php
session_start();
require_once '../config/db.php';
if (!isLoggedIn() || !isAdmin()) redirect(BASE_URL . 'login.php');

$page_title = 'User';
$msg = '';

// Ubah role
if (isset($_GET['toggle_role'])) {
    $id = (int)$_GET['toggle_role'];
    $user = $conn->query("SELECT role FROM users WHERE id=$id")->fetch_assoc();
    if ($user['id'] !== $_SESSION['user_id']) {
        $new_role = $user['role'] === 'admin' ? 'user' : 'admin';
        $conn->query("UPDATE users SET role='$new_role' WHERE id=$id");
        $msg = '<div class="alert alert-success rounded-3"><i class="fas fa-check-circle me-2"></i>Role user berhasil diubah!</div>';
    }
}

// Hapus user
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
        $msg = '<div class="alert alert-success rounded-3"><i class="fas fa-check-circle me-2"></i>User berhasil dihapus!</div>';
    }
}

// Tambah user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];
    
    $cek = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $cek->bind_param('ss', $username, $email);
    $cek->execute();
    if ($cek->get_result()->num_rows > 0) {
        $msg = '<div class="alert alert-danger rounded-3"><i class="fas fa-exclamation-circle me-2"></i>Username atau email sudah digunakan!</div>';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $nama, $username, $email, $hash, $role);
        $stmt->execute();
        $msg = '<div class="alert alert-success rounded-3"><i class="fas fa-check-circle me-2"></i>User berhasil ditambahkan!</div>';
    }
}

$action = $_GET['action'] ?? 'list';
$users_list = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

include 'partials/sidebar.php';
?>

<div class="admin-content">
    <?php include 'partials/topbar.php'; ?>
    <div class="p-4">
        <?= $msg ?>
        
        <?php if ($action === 'add'): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold"><i class="fas fa-user-plus text-purple me-2"></i>Tambah User</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role" class="form-select">
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-success">Tambah User</button>
                            <a href="users.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="fas fa-users-cog text-purple me-2"></i>Daftar User (<?= count($users_list) ?>)</h6>
                <a href="?action=add" class="btn btn-success btn-sm"><i class="fas fa-plus me-1"></i>Tambah User</a>
            </div>
            <div class="card-body p-0">
                <div class="px-4 py-3">
                    <input type="text" id="searchTable" class="form-control" placeholder="🔍 Cari user...">
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Terdaftar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users_list as $i => $u): ?>
                            <tr>
                                <td class="px-4"><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($u['nama']) ?>
                                    <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                    <span class="badge bg-primary ms-1" style="font-size:0.65rem;">Anda</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted">@<?= htmlspecialchars($u['username']) ?></td>
                                <td class="small text-muted"><?= htmlspecialchars($u['email']) ?></td>
                                <td>
                                    <span class="badge <?= $u['role'] === 'admin' ? 'bg-success' : 'bg-secondary' ?> px-3 py-2">
                                        <?= ucfirst($u['role']) ?>
                                    </span>
                                </td>
                                <td class="small text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                                <td class="text-center">
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                    <a href="?toggle_role=<?= $u['id'] ?>" class="btn btn-warning btn-sm me-1" 
                                       title="Ganti Role" data-bs-toggle="tooltip">
                                        <i class="fas fa-exchange-alt"></i>
                                    </a>
                                    <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php else: ?>
                                    <span class="text-muted small">-</span>
                                    <?php endif; ?>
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
