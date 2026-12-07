<?php
session_start();
require_once 'config/db.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    redirect(BASE_URL . (isAdmin() ? 'admin/' : ''));
}

$error = '';
$info  = '';

if (isset($_GET['auth']) && $_GET['auth'] === 'required') {
    $info = 'Akses Terbatas: Anda harus login terlebih dahulu untuk mengakses sistem!';
} elseif (isset($_GET['registered'])) {
    $info = 'Pendaftaran berhasil! Silakan masuk dengan akun Anda.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username/Email dan Password wajib diisi.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['username']= $user['username'];
            $_SESSION['role']    = $user['role'];
            
            if ($user['role'] === 'admin') {
                redirect(BASE_URL . 'admin/');
            } else {
                redirect(BASE_URL);
            }
        } else {
            $error = 'Username atau Password salah. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($is_https)): ?>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <?php endif; ?>
    <title>Masuk ke Akun - <?= SITE_NAME ?></title>
    
    <!-- Favicon & PWA -->
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link rel="apple-touch-icon" href="assets/img/logo.png">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#1B5E20">

    <!-- Fonts & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <style>
        :root {
            --brand-primary: #2E7D32;
            --brand-dark: #1B5E20;
            --brand-secondary: #FF8F00;
            --brand-surface: #ffffff;
            --brand-border: #e2e8f0;
            --brand-text: #1e293b;
            --brand-muted: #64748b;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f5f2;
            background-image: 
                radial-gradient(at 0% 0%, rgba(46, 125, 50, 0.09) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(255, 143, 0, 0.08) 0px, transparent 50%),
                radial-gradient(at 50% 50%, rgba(27, 94, 32, 0.04) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 32px 16px;
            color: var(--brand-text);
        }

        .login-card-container {
            width: 100%;
            max-width: 440px;
            position: relative;
        }

        .login-card {
            background: var(--brand-surface);
            border-radius: 22px;
            box-shadow: 
                0 20px 45px -12px rgba(27, 94, 32, 0.12),
                0 8px 16px -6px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(46, 125, 50, 0.12);
            padding: 38px 32px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        /* Aksen garis warna gradien brand di sisi atas */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #1B5E20 0%, #2E7D32 50%, #FF8F00 100%);
        }

        /* Lingkaran Logo */
        .login-logo-wrapper {
            width: 82px;
            height: 82px;
            margin: 0 auto 16px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border-radius: 50%;
            padding: 4px;
            box-shadow: 0 8px 24px rgba(46, 125, 50, 0.16);
            border: 2px solid #e8f5e9;
            transition: transform 0.3s ease;
        }

        .login-logo-wrapper:hover {
            transform: scale(1.05) rotate(3deg);
        }

        .login-logo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .login-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--brand-dark);
            background: #e8f5e9;
            padding: 3px 12px;
            border-radius: 20px;
            margin-bottom: 8px;
        }

        .login-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--brand-dark);
            line-height: 1.35;
            margin-bottom: 4px;
        }

        .login-subtitle {
            font-size: 0.82rem;
            color: var(--brand-muted);
            margin-bottom: 22px;
        }

        /* Form styling */
        .form-group-item {
            margin-bottom: 16px;
        }

        .form-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            display: block;
        }

        .input-group-custom {
            display: flex;
            align-items: stretch;
            border-radius: 12px;
            border: 1px solid var(--brand-border);
            background: #f8fafc;
            transition: all 0.25s ease;
            overflow: hidden;
        }

        .input-group-custom:focus-within {
            border-color: var(--brand-primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.15);
        }

        .input-group-custom .input-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            background: transparent;
            color: #64748b;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .input-group-custom:focus-within .input-icon {
            color: var(--brand-primary);
        }

        .input-group-custom .form-control {
            border: none;
            padding: 12px 14px 12px 0;
            font-size: 0.92rem;
            color: #1e293b;
            background: transparent;
            box-shadow: none !important;
        }

        .input-group-custom .form-control::placeholder {
            color: #94a3b8;
            font-size: 0.88rem;
        }

        .toggle-password-btn {
            background: transparent;
            border: none;
            padding: 0 14px;
            color: #94a3b8;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }

        .toggle-password-btn:hover {
            color: var(--brand-primary);
        }

        /* Checkbox & Forgot Password */
        .form-check-input {
            cursor: pointer;
            width: 1rem;
            height: 1rem;
            margin-top: 0.15rem;
        }

        .form-check-input:checked {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        .form-check-label {
            font-size: 0.82rem;
            color: #64748b;
            cursor: pointer;
            user-select: none;
        }

        .link-forgot {
            font-size: 0.82rem;
            color: var(--brand-primary);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }

        .link-forgot:hover {
            color: var(--brand-dark);
            text-decoration: underline;
        }

        /* Tombol Masuk */
        .btn-masuk-brand {
            background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 12px;
            border-radius: 12px;
            border: none;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
            box-shadow: 0 6px 16px rgba(27, 94, 32, 0.25);
            letter-spacing: 0.2px;
        }

        .btn-masuk-brand:hover {
            background: linear-gradient(135deg, #388E3C 0%, #1B5E20 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(27, 94, 32, 0.35);
        }

        .btn-masuk-brand:active {
            transform: translateY(0);
        }

        /* Divider & Links */
        .login-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0 16px;
            color: #94a3b8;
            font-size: 0.78rem;
        }

        .login-divider::before, 
        .login-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .login-divider span {
            padding: 0 10px;
        }

        .link-daftar {
            display: block;
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
            text-decoration: none;
        }

        .link-daftar strong {
            color: var(--brand-primary);
            font-weight: 600;
        }

        .link-daftar:hover strong {
            text-decoration: underline;
        }

        .link-kembali-beranda {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: #64748b;
            text-decoration: none;
            margin-top: 14px;
            padding: 6px 14px;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .link-kembali-beranda:hover {
            color: var(--brand-dark);
            background: rgba(46, 125, 50, 0.08);
        }

        /* Tombol Shortcut Pasang Aplikasi */
        .btn-install-badge {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 7px 16px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-install-badge:hover {
            background: #dcfce7;
            color: #14532d;
            border-color: #86efac;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(22, 101, 52, 0.12);
        }

        /* Footer Copy */
        .login-footer-copy {
            text-align: center;
            font-size: 0.76rem;
            color: #64748b;
            margin-top: 22px;
            line-height: 1.6;
        }

        .login-footer-copy strong {
            color: #334155;
        }
    </style>
</head>
<body>

<div class="login-card-container">
    <div class="login-card">
        <!-- Header Logo & Identitas -->
        <div class="text-center">
            <div class="login-logo-wrapper">
                <img src="assets/img/logo.png" alt="Logo IKB-PMPT">
            </div>
            <span class="login-badge">Portal Anggota</span>
            <h4 class="login-title">Sistem Informasi Anggota</h4>
            <p class="login-subtitle">IKB-PMPT Korwil Tangerang</p>
        </div>

        <!-- Alert Notifikasi / Pesan Error -->
        <?php if ($error): ?>
        <div class="alert alert-danger py-2.5 px-3 rounded-3 small mb-3 border-0 d-flex align-items-center" style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;">
            <i class="fas fa-circle-exclamation me-2 fa-lg text-danger"></i>
            <div><?= htmlspecialchars($error) ?></div>
        </div>
        <?php elseif ($info): ?>
        <div class="alert alert-warning py-2.5 px-3 rounded-3 small mb-3 border-0 d-flex align-items-center" style="background:#fffbeb;color:#92400e;border:1px solid #fde68a;">
            <i class="fas fa-circle-info me-2 fa-lg text-warning"></i>
            <div><?= htmlspecialchars($info) ?></div>
        </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form method="POST" autocomplete="on">
            <!-- Username / Email -->
            <div class="form-group-item">
                <label class="form-label" for="inputUsername">
                    <i class="fas fa-user-circle me-1 text-muted"></i> Username atau Email
                </label>
                <div class="input-group-custom">
                    <span class="input-icon">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" 
                           id="inputUsername"
                           name="username" 
                           class="form-control" 
                           placeholder="Masukkan username atau email" 
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" 
                           required 
                           autofocus>
                </div>
            </div>

            <!-- Password -->
            <div class="form-group-item mb-2">
                <label class="form-label" for="passField">
                    <i class="fas fa-lock me-1 text-muted"></i> Kata Sandi
                </label>
                <div class="input-group-custom">
                    <span class="input-icon">
                        <i class="fas fa-key"></i>
                    </span>
                    <input type="password" 
                           id="passField" 
                           name="password" 
                           class="form-control" 
                           placeholder="Masukkan kata sandi" 
                           required>
                    <button type="button" class="toggle-password-btn" id="togglePass" tabindex="-1" title="Lihat/Sembunyikan Kata Sandi">
                        <i class="fas fa-eye-slash"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me & Lupa Password -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">
                        Ingat Saya
                    </label>
                </div>
                <a href="javascript:void(0)" 
                   class="link-forgot" 
                   data-bs-toggle="modal" 
                   data-bs-target="#modalLupaPassword">
                    Lupa Password?
                </a>
            </div>

            <!-- Tombol Masuk -->
            <button type="submit" class="btn-masuk-brand">
                <i class="fas fa-sign-in-alt"></i> Masuk ke Akun
            </button>
        </form>

        <!-- Garis Pemisah -->
        <div class="login-divider">
            <span>atau</span>
        </div>

        <!-- Tautan Registrasi -->
        <a href="register.php" class="link-daftar">
            Belum punya akun? <strong>Daftar Akun Baru</strong> <i class="fas fa-arrow-right ms-1"></i>
        </a>

        <!-- Shortcut Unduh / Pasang Aplikasi -->
        <div class="text-center mt-3 pt-3 border-top">
            <button type="button" 
                    class="btn-install-badge" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modalInstallApp" 
                    onclick="openInstallModal()">
                <i class="fas fa-mobile-screen-button text-success"></i> Pasang Aplikasi di HP & Desktop
            </button>
        </div>
    </div>

    <!-- Tombol Kembali ke Beranda -->
    <div class="text-center mt-2">
        <a href="<?= BASE_URL ?>" class="link-kembali-beranda">
            <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
        </a>
    </div>

    <!-- Footer Copyright -->
    <div class="login-footer-copy">
        &copy; <?= date('Y') ?> <strong>IKB-PMPT Korwil Tangerang</strong><br>
        Persembahan Oleh Agustinus Wandik &mdash; Universitas Pamulang
    </div>
</div>

<!-- Modal Bantuan Lupa Password -->
<div class="modal fade" id="modalLupaPassword" tabindex="-1" aria-labelledby="modalLupaPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-3" style="background: linear-gradient(135deg, #1B5E20, #2E7D32); color: white;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-shield-halved fa-lg text-warning"></i>
                    <h6 class="modal-title fw-bold mb-0 text-white" id="modalLupaPasswordLabel">Bantuan Lupa Kata Sandi</h6>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <div style="width: 60px; height: 60px; margin: 0 auto; background: #e8f5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-key text-success fa-2x"></i>
                    </div>
                </div>
                <h6 class="fw-bold text-dark mb-2">Lupa Kata Sandi Akun Anda?</h6>
                <p class="text-muted small mb-3" style="line-height: 1.6;">
                    Demi keamanan data anggota, reset kata sandi dilakukan melalui Administrator sistem <strong>IKB-PMPT Tangerang</strong>.
                </p>
                <div class="bg-light p-3 rounded-3 text-start small border mb-3">
                    <div class="fw-semibold text-dark mb-1">
                        <i class="fas fa-info-circle text-success me-1"></i> Format Permintaan Reset:
                    </div>
                    <ul class="text-muted mb-0 ps-3">
                        <li>Nama Lengkap Anggota</li>
                        <li>Username atau Email terdaftar</li>
                        <li>Kampus / Angkatan</li>
                    </ul>
                </div>
                <div class="d-grid gap-2">
                    <a href="mailto:ikbpmpt.tangerang@gmail.com?subject=Permintaan%20Reset%20Password%20Akun%20IKB-PMPT" class="btn btn-outline-success fw-semibold py-2 rounded-3">
                        <i class="fas fa-envelope me-2"></i> Kirim Permintaan via Email
                    </a>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light py-2 px-3 justify-content-end">
                <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/modal_install.php'; ?>

<!-- Bootstrap JS & Main JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js?v=<?= time() ?>"></script>
<script>
// Toggle Show/Hide Password
document.getElementById('togglePass')?.addEventListener('click', function() {
    const field = document.getElementById('passField');
    const icon = this.querySelector('i');
    if (!field) return;
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'fas fa-eye';
        this.title = 'Sembunyikan Kata Sandi';
    } else {
        field.type = 'password';
        icon.className = 'fas fa-eye-slash';
        this.title = 'Lihat Kata Sandi';
    }
});
</script>
</body>
</html>
