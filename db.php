<?php
// ============================================
// Konfigurasi Database
// IKB-PMPT Tangerang
// ============================================

define('DB_HOST', getenv('MYSQLHOST') ?: 'localhost');
define('DB_USER', getenv('MYSQLUSER') ?: 'root');
define('DB_PASS', getenv('MYSQLPASSWORD') ?: '');
define('DB_NAME', getenv('MYSQLDATABASE') ?: 'ikbpmpt');
define('DB_PORT', (int)(getenv('MYSQLPORT') ?: 3306));

// Koneksi aman agar tidak menyebabkan HTTP ERROR 500 jika kredensial hosting belum diisi
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Cek koneksi
if ($conn->connect_error) {
    die('<div style="text-align:center;padding:40px 20px;font-family:sans-serif;max-width:550px;margin:50px auto;border:1px solid #ffcdd2;border-radius:12px;background:#ffebee;box-shadow:0 4px 15px rgba(0,0,0,0.05);">
        <h3 style="color:#c62828;margin-bottom:10px;">⚠️ Koneksi Database Gagal</h3>
        <p style="color:#555;font-size:14px;">File <strong>config/db.php</strong> tertimpa atau belum disesuaikan dengan database hosting Anda.</p>
        <div style="background:#fff;padding:15px;border-radius:8px;font-size:13px;text-align:left;color:#333;margin:15px 0;border:1px solid #eee;">
            <strong>DB Host:</strong> ' . htmlspecialchars(DB_HOST) . '<br>
            <strong>DB User:</strong> ' . htmlspecialchars(DB_USER) . '<br>
            <strong>DB Name:</strong> ' . htmlspecialchars(DB_NAME) . '<br>
            <strong>Pesan Error:</strong> ' . htmlspecialchars($conn->connect_error) . '
        </div>
        <p style="font-size:12px;color:#777;line-height:1.5;">
            <strong>Solusi:</strong> Buka File Manager di InfinityFree, buka file <code>config/db.php</code>, lalu isi DB_HOST, DB_USER, DB_PASS, dan DB_NAME sesuai data akun InfinityFree Anda.
        </p>
    </div>');
}

$conn->set_charset('utf8mb4');

// ============================================
// Konstanta Aplikasi
// ============================================
define('SITE_NAME', 'IKB-PMPT Tangerang');
define('SITE_TAGLINE', 'Ikatan Keluarga Besar Pelajar dan Mahasiswa Pegunungan Tolikara');

// Deteksi otomatis URL dasar (HTTPS / HTTP) termasuk dari Cloudflare Tunnel, Ngrok, IP LAN, maupun Localhost
$is_https = (
    (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') ||
    (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ||
    (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') ||
    (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower($_SERVER['HTTP_X_FORWARDED_SSL']) === 'on') ||
    (!empty($_SERVER['HTTP_CF_VISITOR']) && strpos($_SERVER['HTTP_CF_VISITOR'], 'https') !== false)
);
$protocol = $is_https ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Deteksi otomatis path aplikasi (otomatis mengenali jika di subfolder /kpagus/ atau di root domain hosting gratis)
$script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$script_dir = preg_replace('#/(admin|config)$#i', '', $script_dir);
$base_path = rtrim($script_dir, '/') . '/';
if ($base_path === '//') $base_path = '/';

define('BASE_URL', $protocol . $host . $base_path);

// Folder upload gambar absolut (otomatis dibuat jika belum ada, kompatibel Linux hosting & Windows XAMPP)
$upload_dir_path = dirname(__DIR__) . '/assets/img/uploads/';
if (!is_dir($upload_dir_path)) {
    @mkdir($upload_dir_path, 0755, true);
}
define('UPLOAD_DIR', $upload_dir_path);

// Helper functions
function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function sanitize($data) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($conn->real_escape_string($data))));
}

function formatTanggal($date) {
    $bulan = [
        '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
        '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
        '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
    ];
    if (!$date) return '-';
    $parts = explode('-', $date);
    return $parts[2] . ' ' . $bulan[$parts[1]] . ' ' . $parts[0];
}
