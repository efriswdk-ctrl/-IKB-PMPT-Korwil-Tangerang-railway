<?php
// ==============================================================
// Informasi Kontak & Media Sosial Organisasi (tampil di footer & halaman Kontak)
// Isi nilai di bawah ini dengan data resmi. Nilai KOSONG = tidak ditampilkan.
// ==============================================================
if (!defined('SITE_EMAIL'))  define('SITE_EMAIL',  'ikbpmpt.tangerang@gmail.com');
if (!defined('SITE_ALAMAT')) define('SITE_ALAMAT', 'Lagrikola, Tangerang, Banten, Indonesia');
if (!defined('SITE_NAMA_LENGKAP')) define('SITE_NAMA_LENGKAP', 'Ikatan Keluarga Besar Pelajar dan Mahasiswa Pegunungan Tolikara (IKB-PMPT) Korwil Tangerang');
if (!defined('SITE_TELP'))   define('SITE_TELP',   '');   // contoh: '+62 8xx-xxxx-xxxx'
if (!defined('SITE_WA'))     define('SITE_WA',     '');   // contoh: '628xxxxxxxxxx' (tanpa + dan spasi)
if (!defined('SITE_FB'))     define('SITE_FB',     '');   // contoh: 'https://www.facebook.com/namaakun'
if (!defined('SITE_IG'))     define('SITE_IG',     '');   // contoh: 'https://www.instagram.com/namaakun'
if (!defined('SITE_YT'))     define('SITE_YT',     '');   // contoh: 'https://www.youtube.com/@namakanal'
if (!defined('SITE_MAPS'))   define('SITE_MAPS',   '');   // tautan Google Maps (opsional)

// Daftar media sosial yang sudah diisi
function siteSocials() {
    $list = [];
    if (SITE_FB !== '') $list[] = ['Facebook',  'fab fa-facebook-f', SITE_FB];
    if (SITE_IG !== '') $list[] = ['Instagram', 'fab fa-instagram',  SITE_IG];
    if (SITE_YT !== '') $list[] = ['YouTube',   'fab fa-youtube',    SITE_YT];
    if (SITE_WA !== '') $list[] = ['WhatsApp',  'fab fa-whatsapp',   'https://wa.me/' . preg_replace('/\D+/', '', SITE_WA)];
    if (SITE_EMAIL !== '') $list[] = ['Email',  'fas fa-envelope',   'mailto:' . SITE_EMAIL];
    return $list;
}

// Apakah file upload ada di server
function uploadAda($file) {
    return !empty($file) && is_file(UPLOAD_DIR . $file);
}

// Potongan teks ringkas (aman multibyte, tanpa tag HTML)
function ringkas($teks, $maks = 120) {
    $teks = trim(preg_replace('/\s+/', ' ', strip_tags((string)$teks)));
    if (mb_strlen($teks) <= $maks) return $teks;
    return rtrim(mb_substr($teks, 0, $maks)) . '…';
}

// Header halaman dalam (breadcrumb + judul + subjudul), gaya mengikuti referensi
function pageHead($judul, $sub = '', $crumbs = []) {
    echo '<section class="page-head"><div class="container">';
    echo '<div class="crumbs"><a href="' . BASE_URL . '">Utama</a>';
    foreach ($crumbs as $c) {
        echo '<span class="sep">/</span>';
        echo $c[1] ? '<a href="' . htmlspecialchars($c[1]) . '">' . htmlspecialchars($c[0]) . '</a>' : '<span>' . htmlspecialchars($c[0]) . '</span>';
    }
    echo '</div><h1>' . htmlspecialchars($judul) . '</h1>';
    if ($sub !== '') echo '<p>' . htmlspecialchars($sub) . '</p>';
    echo '</div></section>';
}

// Kartu pengurus (dipakai di Beranda & halaman Struktur Kepengurusan)
function kartuPengurus($p) {
    echo '<div class="card-x pengurus-card"><div class="photo">';
    if (uploadAda($p['foto'])) {
        echo '<img src="' . BASE_URL . 'assets/img/uploads/' . htmlspecialchars($p['foto']) . '" alt="' . htmlspecialchars($p['nama']) . '" loading="lazy">';
    } else {
        echo '<div class="empty"><i class="fas fa-user"></i></div>';
    }
    echo '</div><div class="body"><h4>' . htmlspecialchars($p['nama']) . '</h4><p class="jabatan">' . htmlspecialchars($p['jabatan']) . '</p></div></div>';
}
