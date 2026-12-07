-- ============================================
-- DATABASE: ikbpmpt
-- Website Profil Organisasi IKB-PMPT Tangerang
-- ============================================
CREATE DATABASE IF NOT EXISTS `ikbpmpt` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ikbpmpt`;
-- (Catatan: Jika import ke hosting gratis cPanel/InfinityFree, pilih database Anda terlebih dahulu lalu abaikan baris CREATE DATABASE di atas)

-- Tabel Users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
  `foto` VARCHAR(200) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Kegiatan
CREATE TABLE IF NOT EXISTS `kegiatan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(200) NOT NULL,
  `deskripsi` TEXT,
  `tanggal` DATE,
  `lokasi` VARCHAR(200),
  `gambar` VARCHAR(200) DEFAULT NULL,
  `status` ENUM('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Galeri
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(200) NOT NULL,
  `deskripsi` TEXT,
  `gambar` VARCHAR(200) NOT NULL,
  `kategori` VARCHAR(100) DEFAULT 'umum',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Pengurus
CREATE TABLE IF NOT EXISTS `pengurus` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `jabatan` VARCHAR(100) NOT NULL,
  `periode` VARCHAR(50),
  `foto` VARCHAR(200) DEFAULT NULL,
  `urutan` INT DEFAULT 0,
  `aktif` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Kontak/Pesan
CREATE TABLE IF NOT EXISTS `pesan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subjek` VARCHAR(200),
  `pesan` TEXT NOT NULL,
  `dibaca` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Pengumuman
CREATE TABLE IF NOT EXISTS `pengumuman` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(200) NOT NULL,
  `isi` TEXT,
  `tanggal` DATE,
  `status` ENUM('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- DATA AWAL (SEED)
-- ============================================

-- Admin default: admin / 12345 | User default: user / 12345
INSERT INTO `users` (`nama`, `username`, `email`, `password`, `role`) VALUES
('Administrator', 'admin', 'admin@ikbpmpt.org', '$2y$10$3O4fxn94Wzxl9L.xmChM/edyO/lW.qBtnV5ncoatg8MusBaFHuxKe', 'admin'),
('Anggota Organisasi', 'user', 'user@ikbpmpt.org', '$2y$10$3O4fxn94Wzxl9L.xmChM/edyO/lW.qBtnV5ncoatg8MusBaFHuxKe', 'user');

-- Kegiatan sample
INSERT INTO `kegiatan` (`judul`, `deskripsi`, `tanggal`, `lokasi`, `status`) VALUES
('Musyawarah Besar (MUBES) IKB-PMPT Tangerang', 'Musyawarah Besar merupakan agenda tahunan organisasi untuk memilih kepengurusan baru dan menetapkan program kerja organisasi IKB-PMPT Korwil Tangerang.', '2024-03-12', 'Tangerang, Banten', 'aktif'),
('Perayaan HUT Organisasi IKB-PMPT', 'Perayaan hari ulang tahun organisasi IKB-PMPT Tangerang yang dihadiri seluruh anggota dan alumni sebagai bentuk syukur atas perjalanan organisasi.', '2024-12-30', 'Tangerang, Banten', 'aktif'),
('Seminar Kepemimpinan dan Pengembangan Diri', 'Seminar yang membahas tentang kepemimpinan, tanggung jawab, keberanian, dan pengembangan keilmuan bagi mahasiswa Tolikara di Tangerang.', '2024-06-15', 'Universitas Pamulang, Tangerang', 'aktif'),
('Bakti Sosial Anggota IKB-PMPT', 'Kegiatan bakti sosial sebagai wujud kepedulian anggota IKB-PMPT terhadap lingkungan sekitar di wilayah Tangerang.', '2024-08-20', 'Tangerang, Banten', 'aktif'),
('Pertemuan Rutin Bulanan', 'Pertemuan rutin seluruh anggota IKB-PMPT Korwil Tangerang untuk membahas perkembangan organisasi dan rencana kegiatan.', '2024-09-10', 'Sekretariat IKB-PMPT Tangerang', 'aktif');

-- Data Pengurus Resmi (12 Pengurus & Foto)
INSERT INTO `pengurus` (`id`, `nama`, `jabatan`, `periode`, `foto`, `urutan`, `aktif`) VALUES
(1, 'Yalli Kogoya', 'Ketua Umum', '2024-2025', 'peng_1791564715.png', 1, 1),
(2, 'Bimo Enumbi', 'Wakil Ketua', '2024-2025', 'peng_1791565388.png', 2, 1),
(3, 'Marlon Kogoya', 'Sekretaris Umum', '2024-2025', 'peng_1791565309.png', 3, 1),
(4, 'Deno Kogoya', 'Wakil Sekretaris', '2024-2025', 'peng_1791565290.png', 4, 1),
(5, 'Amanda Towom', 'Bendahara Umum', '2024-2025', 'peng_1791565258.png', 5, 1),
(6, 'Apner Itlay', 'Wakil Bendahara', '2024-2025', 'peng_1791565242.png', 6, 1),
(7, 'Delince', 'Biro Kerohanian', '2024-2025', 'peng_1791565224.png', 7, 1),
(8, 'Charles Jigibalom', 'Biro Pendidikan', '2024-2025', 'peng_1791564813.png', 8, 1),
(9, 'Lisan Busub', 'Biro Olahraga', '2024-2025', 'peng_1791564935.png', 9, 1),
(10, 'Demira Jikwa', 'Biro Humas', '2024-2025', 'peng_1791565006.png', 10, 1),
(11, 'Yulias Keroman', 'Biro Seni Budaya', '2024-2025', 'peng_1791565074.png', 11, 1),
(12, 'Oscar Ugipa', 'Biro Usaha Dana', '2024-2025', 'peng_1791565147.png', 12, 1);

-- Pengumuman sample
INSERT INTO `pengumuman` (`judul`, `isi`, `tanggal`, `status`) VALUES
('Selamat Datang di Website Resmi IKB-PMPT Tangerang', 'Kami dengan bangga mempersembahkan website resmi Ikatan Keluarga Besar Pelajar dan Mahasiswa Pegunungan Tolikara (IKB-PMPT) Korwil Tangerang. Website ini hadir sebagai sarana informasi dan komunikasi bagi seluruh anggota dan masyarakat umum.', '2024-01-01', 'aktif'),
('Pendaftaran Anggota Baru IKB-PMPT 2024', 'Bagi mahasiswa/i yang berasal dari Kabupaten Tolikara dan sedang menempuh pendidikan di wilayah Tangerang, kami membuka pendaftaran anggota baru. Hubungi pengurus untuk informasi lebih lanjut.', '2024-02-01', 'aktif');

-- ============================================
-- FITUR TENTANG KAMI: PROFIL, SEJARAH, & AD/ART
-- ============================================

-- Tabel Profil & Sejarah
CREATE TABLE IF NOT EXISTS `organisasi_profil` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tipe` VARCHAR(50) NOT NULL UNIQUE,
  `judul` VARCHAR(255) NOT NULL,
  `konten` TEXT NOT NULL,
  `meta_data` TEXT DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Linimasa Milestone Sejarah
CREATE TABLE IF NOT EXISTS `sejarah_milestone` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tahun` VARCHAR(50) NOT NULL,
  `judul` VARCHAR(200) NOT NULL,
  `keterangan` TEXT,
  `icon` VARCHAR(50) DEFAULT 'fas fa-flag',
  `urutan` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Butir AD/ART
CREATE TABLE IF NOT EXISTS `adart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `bab` VARCHAR(150) NOT NULL,
  `isi` TEXT NOT NULL,
  `urutan` INT DEFAULT 0,
  `aktif` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

