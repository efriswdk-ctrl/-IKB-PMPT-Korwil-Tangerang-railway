<?php
// ==============================================================
// Helper & Handler CRUD: Tentang Kami (Sejarah & AD/ART)
// Kompatibel dengan MySQL Hosting & Fallback Otomatis
// ==============================================================

if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config/db.php';
}

// Inisialisasi struktur tabel otomatis di MySQL jika belum ada
function initTentangKamiTables($conn) {
    if (!$conn || $conn->connect_error) return;

    // 1. Tabel Profil & Sejarah
    $sql1 = "CREATE TABLE IF NOT EXISTS `organisasi_profil` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tipe` VARCHAR(50) NOT NULL UNIQUE,
        `judul` VARCHAR(255) NOT NULL,
        `konten` TEXT NOT NULL,
        `meta_data` TEXT DEFAULT NULL,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    @$conn->query($sql1);

    // 2. Tabel Linimasa / Milestone Sejarah
    $sql2 = "CREATE TABLE IF NOT EXISTS `sejarah_milestone` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tahun` VARCHAR(50) NOT NULL,
        `judul` VARCHAR(200) NOT NULL,
        `keterangan` TEXT,
        `icon` VARCHAR(50) DEFAULT 'fas fa-flag',
        `urutan` INT DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    @$conn->query($sql2);

    // 3. Tabel Butir Pasal AD/ART
    $sql3 = "CREATE TABLE IF NOT EXISTS `adart` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `bab` VARCHAR(150) NOT NULL,
        `isi` TEXT NOT NULL,
        `urutan` INT DEFAULT 0,
        `aktif` TINYINT(1) DEFAULT 1,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    @$conn->query($sql3);

    // Seed Data Default jika tabel masih kosong
    $check_sejarah = @$conn->query("SELECT COUNT(*) c FROM organisasi_profil WHERE tipe='sejarah'");
    if ($check_sejarah && $check_sejarah->fetch_assoc()['c'] == 0) {
        $sejarah_konten = "Organisasi mahasiswa memiliki peran penting dalam membangun kebersamaan, mengembangkan jiwa kepemimpinan, serta menjadi sarana penyaluran aspirasi bagi mahasiswa dari latar belakang daerah. Salah satu organisasi yang aktif dalam upaya tersebut adalah IKB-PMPT (Ikatan Keluarga Besar Pelajar dan Mahasiswa Pegunungan Tolikara) Korwil Tangerang.\n\nOrganisasi ini dibentuk oleh para senior yang berasal dari Kabupaten Tolikara, Papua dengan tujuan untuk mempererat tali persaudaraan, meningkatkan kualitas pendidikan, serta menjadi wadah bagi mahasiswa yang berasal dari Kabupaten Tolikara dalam menyuarakan hak dan kepentingan mereka di berbagai jenjang pendidikan di wilayah Tangerang, Banten.\n\nMenetapkan organisasi ini pada saat Musyawarah Besar (MUBES) dari Badan Pengurus Harian (BPH) Se-Jawa dan Bali Tahun 2018 bertempat di Bandung. Organisasi ini sejak resmi didirikan pada tanggal 30 Desember 2018. Musyawarah Besar ke-1 kota studi Tangerang diselenggarakan pada tanggal 12 Maret 2018 bertempat di Lagrikola Tangerang, Provinsi Banten.";
        $meta_sejarah = json_encode([
            'tanggal_berdiri' => '30 Desember 2018',
            'mubes_1'         => '12 Maret 2018 di Lagrikola Tangerang Banten',
            'kota_studi'      => 'Tangerang, Banten',
            'asal_daerah'     => 'Kabupaten Tolikara, Papua'
        ]);
        $stmt = $conn->prepare("INSERT INTO organisasi_profil (tipe, judul, konten, meta_data) VALUES ('sejarah', 'Latar Belakang & Tonggak Sejarah', ?, ?)");
        if ($stmt) {
            $stmt->bind_param('ss', $sejarah_konten, $meta_sejarah);
            $stmt->execute();
        }

        $visi_konten = "Menjadi organisasi mahasiswa yang berintegritas, mandiri, unggul, dan berkarakter dalam mencetak generasi intelektual Tolikara yang mampu bersaing di kancah nasional serta berkontribusi nyata dalam pembangunan Kabupaten Tolikara, Provinsi Papua.";
        $misi_data = json_encode([
            "Mempererat tali persaudaraan dan solidaritas antar mahasiswa asal Kabupaten Tolikara di Tangerang.",
            "Meningkatkan kualitas sumber daya manusia (SDM) dan mutu pendidikan anggota.",
            "Mengembangkan jiwa kepemimpinan, tanggung jawab sosial, dan integritas intelektual.",
            "Menjadi wadah aspirasi resmi mahasiswa Tolikara dalam era keterbukaan dan digitalisasi.",
            "Mempersiapkan kader-kader yang siap berkiprah di sektor pemerintahan, swasta, dan masyarakat luas."
        ]);
        $stmt_vm = $conn->prepare("INSERT INTO organisasi_profil (tipe, judul, konten, meta_data) VALUES ('visi_misi', 'Visi & Misi Organisasi', ?, ?)");
        if ($stmt_vm) {
            $stmt_vm->bind_param('ss', $visi_konten, $misi_data);
            $stmt_vm->execute();
        }

        $hukum_konten = "Berdasarkan Bab II Laporan Kerja Praktek, Anggaran Dasar dan Anggaran Rumah Tangga (AD/ART) merupakan hukum tertinggi yang disepakati bersama demi keteraturan dan kedisiplinan organisasi.";
        $meta_hukum = json_encode([
            'ad' => 'Mengatur asas, tujuan, fungsi, identitas suku, kedaulatan organisasi, dan struktur kekuasaan tertinggi dalam Musyawarah Besar (MUBES).',
            'art' => 'Pedoman operasional harian mengenai hak dan kewajiban anggota, tata kerja pengurus BPH, keuangan, dan disiplin organisasi.',
            'mubes' => 'Ketetapan Musyawarah Besar BPH Se-Jawa & Bali di Bandung dan MUBES I di Lagrikola Tangerang sebagai legitimasi historis.'
        ]);
        $stmt_hk = $conn->prepare("INSERT INTO organisasi_profil (tipe, judul, konten, meta_data) VALUES ('dasar_hukum', 'Dasar Hukum & Konstitusi', ?, ?)");
        if ($stmt_hk) {
            $stmt_hk->bind_param('ss', $hukum_konten, $meta_hukum);
            $stmt_hk->execute();
        }
    }

    $check_milestone = @$conn->query("SELECT COUNT(*) c FROM sejarah_milestone");
    if ($check_milestone && $check_milestone->fetch_assoc()['c'] == 0) {
        $milestones = [
            ['Tahun 2015', 'Dukungan Sentral Se-Jawa & Bali', 'Dukungan sentral organisasi induk Se-Jawa & Bali', 'fas fa-handshake', 1],
            ['12 Maret 2018', 'MUBES I Tangerang', 'MUBES I di Lagrikola Tangerang Banten', 'fas fa-users-cog', 2],
            ['Mubes Bandung', 'Penetapan BPH Se-Jawa & Bali', 'Penetapan BPH IKB-PMPT Se-Jawa & Bali', 'fas fa-award', 3],
            ['30 Des 2018', 'Deklarasi Resmi Korwil Tangerang', 'Deklarasi Berdirinya Korwil Tangerang', 'fas fa-flag', 4]
        ];
        $st = $conn->prepare("INSERT INTO sejarah_milestone (tahun, judul, keterangan, icon, urutan) VALUES (?, ?, ?, ?, ?)");
        if ($st) {
            foreach ($milestones as $m) {
                $st->bind_param('ssssi', $m[0], $m[1], $m[2], $m[3], $m[4]);
                $st->execute();
            }
        }
    }

    $check_adart = @$conn->query("SELECT COUNT(*) c FROM adart");
    if ($check_adart && $check_adart->fetch_assoc()['c'] == 0) {
        $bab_list = [
            [
                'BAB I: Nama, Waktu, Tempat & Kedudukan',
                "Pasal 1 (Nama): Organisasi ini bernama Ikatan Keluarga Besar Pelajar dan Mahasiswa Pegunungan Tolikara (IKB-PMPT) Korwil Tangerang.\nPasal 2 (Waktu & Tempat): Organisasi ini didirikan pada tanggal 30 Desember 2018 bertempat di Lagrikola Tangerang, Provinsi Banten untuk jangka waktu yang tidak ditentukan.\nPasal 3 (Kedudukan): IKB-PMPT Korwil Tangerang berkedudukan di wilayah Kota Tangerang, Tangerang Selatan, dan Kabupaten Tangerang, Provinsi Banten.",
                1
            ],
            [
                'BAB II: Asas, Sifat, dan Tujuan Organisasi',
                "Pasal 4 (Asas): IKB-PMPT Korwil Tangerang berasaskan Pancasila dan Undang-Undang Dasar Negara Republik Indonesia 1945.\nPasal 5 (Sifat): Organisasi ini bersifat kekeluargaan, independen, menjunjung tinggi nilai moral, serta tidak berafiliasi dengan partai politik mana pun.\nPasal 6 (Tujuan): Menjalin persatuan seluruh mahasiswa Tolikara, memperjuangkan hak-hak pendidikan, meningkatkan kualitas akademik, serta membentuk insan intelek yang cinta tanah kelahiran Papua.",
                2
            ],
            [
                'BAB III: Status, Hak, dan Kewajiban Anggota',
                "Pasal 7 (Keanggotaan): Anggota IKB-PMPT terdiri dari seluruh pelajar dan mahasiswa asal Kabupaten Tolikara yang sedang menempuh pendidikan di wilayah Tangerang Raya.\nPasal 8 (Hak Anggota): Setiap anggota berhak memilih dan dipilih, menyampaikan ide, saran, dan kritik yang membangun, serta menggunakan fasilitas organisasi sesuai aturan.\nPasal 9 (Kewajiban Anggota): Wajib mentaati AD/ART, menjaga kehormatan nama baik organisasi, serta berpartisipasi aktif dalam kegiatan resmi organisasi.",
                3
            ],
            [
                'BAB IV: Struktur Kepengurusan & MUBES',
                "Pasal 10 (Kekuasaan Tertinggi): Kekuasaan tertinggi dipegang oleh Musyawarah Besar (MUBES) yang diselenggarakan pada akhir periode kepengurusan.\nPasal 11 (Badan Pengurus Harian): Dipimpin oleh seorang Ketua Umum dan dibantu oleh Wakil Ketua, Sekretaris, Bendahara, serta bidang-bidang teknis.\nPasal 12 (Masa Bakti): Periode kepengurusan berlaku selama 1 (satu) hingga 2 (dua) tahun dan dapat dipilih kembali sesuai ketetapan MUBES.",
                4
            ],
            [
                'BAB V: Keuangan & Penutup',
                "Pasal 13 (Sumber Keuangan): Keuangan organisasi diperoleh dari iuran wajib anggota, donasi sukarela para senior/alumni, serta dana usaha mandiri yang sah.\nPasal 14 (Transparansi): Laporan keuangan wajib dipertanggungjawabkan di hadapan forum Musyawarah Besar (MUBES).\nPasal 15 (Perubahan AD/ART): Perubahan AD/ART hanya sah jika diputuskan dalam Musyawarah Besar yang dihadiri sekurang-kurangnya 2/3 dari jumlah anggota aktif.",
                5
            ]
        ];
        $st_ad = $conn->prepare("INSERT INTO adart (bab, isi, urutan, aktif) VALUES (?, ?, ?, 1)");
        if ($st_ad) {
            foreach ($bab_list as $b) {
                $st_ad->bind_param('ssi', $b[0], $b[1], $b[2]);
                $st_ad->execute();
            }
        }
    }
}

// Inisialisasi awal jika ada koneksi
global $conn;
if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    initTentangKamiTables($conn);
}

// ==============================================================
// FUNGSI PENGELOLAAN SEJARAH
// ==============================================================

function getSejarahData($conn) {
    $default = [
        'judul' => 'Latar Belakang & Tonggak Sejarah',
        'konten' => "Organisasi mahasiswa memiliki peran penting dalam membangun kebersamaan, mengembangkan jiwa kepemimpinan, serta menjadi sarana penyaluran aspirasi bagi mahasiswa dari latar belakang daerah. Salah satu organisasi yang aktif dalam upaya tersebut adalah IKB-PMPT (Ikatan Keluarga Besar Pelajar dan Mahasiswa Pegunungan Tolikara) Korwil Tangerang.\n\nOrganisasi ini dibentuk oleh para senior yang berasal dari Kabupaten Tolikara, Papua dengan tujuan untuk mempererat tali persaudaraan, meningkatkan kualitas pendidikan, serta menjadi wadah bagi mahasiswa yang berasal dari Kabupaten Tolikara dalam menyuarakan hak dan kepentingan mereka di berbagai jenjang pendidikan di wilayah Tangerang, Banten.\n\nMenetapkan organisasi ini pada saat Musyawarah Besar (MUBES) dari Badan Pengurus Harian (BPH) Se-Jawa dan Bali Tahun 2018 bertempat di Bandung. Organisasi ini sejak resmi didirikan pada tanggal 30 Desember 2018. Musyawarah Besar ke-1 kota studi Tangerang diselenggarakan pada tanggal 12 Maret 2018 bertempat di Lagrikola Tangerang, Provinsi Banten.",
        'tanggal_berdiri' => '30 Desember 2018',
        'mubes_1' => '12 Maret 2018 di Lagrikola Tangerang Banten',
        'kota_studi' => 'Tangerang, Banten',
        'asal_daerah' => 'Kabupaten Tolikara, Papua'
    ];

    if ($conn && !$conn->connect_error) {
        $res = @$conn->query("SELECT * FROM organisasi_profil WHERE tipe='sejarah' LIMIT 1");
        if ($res && $row = $res->fetch_assoc()) {
            $meta = !empty($row['meta_data']) ? json_decode($row['meta_data'], true) : [];
            return array_merge($default, [
                'judul' => $row['judul'],
                'konten' => $row['konten'],
                'tanggal_berdiri' => $meta['tanggal_berdiri'] ?? $default['tanggal_berdiri'],
                'mubes_1' => $meta['mubes_1'] ?? $default['mubes_1'],
                'kota_studi' => $meta['kota_studi'] ?? $default['kota_studi'],
                'asal_daerah' => $meta['asal_daerah'] ?? $default['asal_daerah']
            ]);
        }
    }
    return $default;
}

function updateSejarahData($conn, $judul, $konten, $tanggal_berdiri, $mubes_1, $kota_studi, $asal_daerah) {
    if (!$conn || $conn->connect_error) return false;
    $meta = json_encode([
        'tanggal_berdiri' => $tanggal_berdiri,
        'mubes_1' => $mubes_1,
        'kota_studi' => $kota_studi,
        'asal_daerah' => $asal_daerah
    ]);
    $stmt = $conn->prepare("UPDATE organisasi_profil SET judul=?, konten=?, meta_data=? WHERE tipe='sejarah'");
    if ($stmt) {
        $stmt->bind_param('sss', $judul, $konten, $meta);
        return $stmt->execute();
    }
    return false;
}

function getSejarahMilestones($conn) {
    $list = [];
    if ($conn && !$conn->connect_error) {
        $res = @$conn->query("SELECT * FROM sejarah_milestone ORDER BY urutan ASC, id ASC");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $list[] = $row;
            }
        }
    }
    if (empty($list)) {
        $list = [
            ['id' => 1, 'tahun' => 'Tahun 2015', 'judul' => 'Dukungan Sentral Se-Jawa & Bali', 'keterangan' => 'Dukungan sentral organisasi induk Se-Jawa & Bali', 'icon' => 'fas fa-handshake', 'urutan' => 1],
            ['id' => 2, 'tahun' => '12 Maret 2018', 'judul' => 'MUBES I Tangerang', 'keterangan' => 'MUBES I di Lagrikola Tangerang Banten', 'icon' => 'fas fa-users-cog', 'urutan' => 2],
            ['id' => 3, 'tahun' => 'Mubes Bandung', 'judul' => 'Penetapan BPH Se-Jawa & Bali', 'keterangan' => 'Penetapan BPH IKB-PMPT Se-Jawa & Bali', 'icon' => 'fas fa-award', 'urutan' => 3],
            ['id' => 4, 'tahun' => '30 Des 2018', 'judul' => 'Deklarasi Resmi Korwil Tangerang', 'keterangan' => 'Deklarasi Berdirinya Korwil Tangerang', 'icon' => 'fas fa-flag', 'urutan' => 4]
        ];
    }
    return $list;
}

// ==============================================================
// FUNGSI PENGELOLAAN VISI, MISI, & AD/ART
// ==============================================================

function getProfilData($conn) {
    $default = [
        'visi' => "Menjadi organisasi mahasiswa yang berintegritas, mandiri, unggul, dan berkarakter dalam mencetak generasi intelektual Tolikara yang mampu bersaing di kancah nasional serta berkontribusi nyata dalam pembangunan Kabupaten Tolikara, Provinsi Papua.",
        'misi' => [
            "Mempererat tali persaudaraan dan solidaritas antar mahasiswa asal Kabupaten Tolikara di Tangerang.",
            "Meningkatkan kualitas sumber daya manusia (SDM) dan mutu pendidikan anggota.",
            "Mengembangkan jiwa kepemimpinan, tanggung jawab sosial, dan integritas intelektual.",
            "Menjadi wadah aspirasi resmi mahasiswa Tolikara dalam era keterbukaan dan digitalisasi.",
            "Mempersiapkan kader-kader yang siap berkiprah di sektor pemerintahan, swasta, dan masyarakat luas."
        ],
        'dasar_hukum' => "Berdasarkan Bab II Laporan Kerja Praktek, Anggaran Dasar dan Anggaran Rumah Tangga (AD/ART) merupakan hukum tertinggi yang disepakati bersama demi keteraturan dan kedisiplinan organisasi."
    ];

    if ($conn && !$conn->connect_error) {
        $res_vm = @$conn->query("SELECT * FROM organisasi_profil WHERE tipe='visi_misi' LIMIT 1");
        if ($res_vm && $row_vm = $res_vm->fetch_assoc()) {
            $default['visi'] = $row_vm['konten'];
            if (!empty($row_vm['meta_data'])) {
                $m = json_decode($row_vm['meta_data'], true);
                if (is_array($m)) $default['misi'] = $m;
            }
        }
        $res_hk = @$conn->query("SELECT * FROM organisasi_profil WHERE tipe='dasar_hukum' LIMIT 1");
        if ($res_hk && $row_hk = $res_hk->fetch_assoc()) {
            $default['dasar_hukum'] = $row_hk['konten'];
        }
    }
    return $default;
}

function updateProfilVisiMisi($conn, $visi, $misi_array, $dasar_hukum) {
    if (!$conn || $conn->connect_error) return false;
    $meta_misi = json_encode($misi_array);

    $st1 = $conn->prepare("UPDATE organisasi_profil SET konten=?, meta_data=? WHERE tipe='visi_misi'");
    if ($st1) {
        $st1->bind_param('ss', $visi, $meta_misi);
        $st1->execute();
    }

    $st2 = $conn->prepare("UPDATE organisasi_profil SET konten=? WHERE tipe='dasar_hukum'");
    if ($st2) {
        $st2->bind_param('s', $dasar_hukum);
        $st2->execute();
    }
    return true;
}

function getAdArtList($conn, $hanya_aktif = false) {
    $list = [];
    if ($conn && !$conn->connect_error) {
        $where = $hanya_aktif ? "WHERE aktif=1" : "";
        $res = @$conn->query("SELECT * FROM adart $where ORDER BY urutan ASC, id ASC");
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $list[] = $row;
            }
        }
    }
    return $list;
}
