<?php
// Halaman gabungan lama sudah dipecah menjadi halaman terpisah.
// Tautan lama diarahkan ke Profil & Sejarah (menu pertama di dropdown Tentang Kami).
require_once 'config/db.php';
header("Location: " . BASE_URL . "profil.php");
exit;
