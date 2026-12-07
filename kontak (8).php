<?php
session_start();
require_once 'config/db.php';

$page_title = 'Kontak';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');
    
    if (empty($nama) || empty($email) || empty($pesan)) {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $stmt = $conn->prepare("INSERT INTO pesan (nama, email, pesan) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $nama, $email, $pesan);
        if ($stmt->execute()) {
            $success = 'Pesan Anda telah berhasil dikirim! Pengurus IKB-PMPT akan segera merespons.';
        } else {
            $error = 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.';
        }
    }
}

include 'includes/header.php';
pageHead('Kontak', 'Hubungi sekretariat IKB-PMPT Korwil Tangerang atau kirim pesan dan aspirasi Anda', [['Kontak', null]]);
?>

<section class="sec">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2 style="font-size:1.7rem;">Kontak Kami</h2>
                <p class="mb-4">Daftar kontak yang bisa dihubungi.</p>

                <?php if (SITE_ALAMAT !== ''): ?>
                <div class="contact-item">
                    <div class="ico"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h5>Lokasi</h5>
                        <?php if (SITE_MAPS !== ''): ?><a href="<?= htmlspecialchars(SITE_MAPS) ?>" target="_blank" rel="noopener"><?= htmlspecialchars(SITE_ALAMAT) ?></a>
                        <?php else: ?><p><?= htmlspecialchars(SITE_ALAMAT) ?></p><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (SITE_EMAIL !== ''): ?>
                <div class="contact-item">
                    <div class="ico"><i class="fas fa-envelope"></i></div>
                    <div><h5>Email</h5><a href="mailto:<?= htmlspecialchars(SITE_EMAIL) ?>"><?= htmlspecialchars(SITE_EMAIL) ?></a></div>
                </div>
                <?php endif; ?>

                <?php if (SITE_TELP !== ''): ?>
                <div class="contact-item">
                    <div class="ico"><i class="fas fa-phone"></i></div>
                    <div><h5>Telepon / WhatsApp</h5><p><?= htmlspecialchars(SITE_TELP) ?></p></div>
                </div>
                <?php endif; ?>

                <?php $sosmed = array_filter(siteSocials(), function ($s) { return strpos($s[2], 'http') === 0; }); ?>
                <?php if (!empty($sosmed)): ?>
                <div class="contact-item">
                    <div class="ico"><i class="fas fa-share-alt"></i></div>
                    <div>
                        <h5>Media Sosial</h5>
                        <?php foreach ($sosmed as $s): ?>
                        <a href="<?= htmlspecialchars($s[2]) ?>" target="_blank" rel="noopener" class="me-3"><i class="<?= $s[1] ?> me-1"></i><?= $s[0] ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-7">
                <div class="card-x" style="padding:32px;">
                    <h2 style="font-size:1.5rem;">Kirim Sebuah Pesan</h2>
                    <p class="mb-4">Kirim pesan di bawah ini kepada kami jika ada yang ingin ditanyakan.</p>

                    <?php if ($success): ?>
                    <div class="alert alert-success border-0"><i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                    <div class="alert alert-danger border-0"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" class="form-ikb">
                        <div class="mb-3">
                            <label for="nama">Nama</label>
                            <input type="text" id="nama" name="nama" class="form-control" required value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="mb-4">
                            <label for="pesan">Pesan</label>
                            <textarea id="pesan" name="pesan" rows="5" class="form-control" required><?= htmlspecialchars($_POST['pesan'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn-g btn"><i class="fas fa-paper-plane me-2"></i>Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sec sec-soft">
    <div class="container" style="max-width:820px;">
        <div class="sec-head"><h2>Pertanyaan yang Sering Ditanyakan</h2></div>
        <div class="accordion faq" id="accordionQA">
            <div class="accordion-item">
                <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#qa1">Siapa saja yang berhak bergabung menjadi anggota IKB-PMPT Korwil Tangerang?</button></h3>
                <div id="qa1" class="accordion-collapse collapse" data-bs-parent="#accordionQA"><div class="accordion-body">Seluruh pelajar dan mahasiswa yang berasal dari Kabupaten Tolikara, Papua, yang sedang menempuh pendidikan di wilayah Tangerang, Banten.</div></div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#qa2">Kapan IKB-PMPT Korwil Tangerang resmi didirikan?</button></h3>
                <div id="qa2" class="accordion-collapse collapse" data-bs-parent="#accordionQA"><div class="accordion-body">Resmi didirikan pada 30 Desember 2018, setelah penetapan melalui MUBES BPH Se-Jawa dan Bali di Bandung serta Musyawarah Besar ke-1 di Lagrikola, Tangerang.</div></div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#qa3">Apa saja kegiatan yang diselenggarakan?</button></h3>
                <div id="qa3" class="accordion-collapse collapse" data-bs-parent="#accordionQA"><div class="accordion-body">Antara lain Musyawarah Besar (MUBES), perayaan HUT organisasi, seminar kepemimpinan dan pengembangan diri, bakti sosial, serta pertemuan rutin bulanan. Selengkapnya dapat dilihat di halaman <a href="<?= BASE_URL ?>artikel.php">Artikel</a>.</div></div>
            </div>
            <div class="accordion-item">
                <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#qa4">Bagaimana cara mendaftar akun di website ini?</button></h3>
                <div id="qa4" class="accordion-collapse collapse" data-bs-parent="#accordionQA"><div class="accordion-body">Calon anggota dapat menghubungi pengurus melalui formulir di atas atau mendaftar langsung melalui halaman <a href="<?= BASE_URL ?>register.php">Daftar Akun Baru</a>.</div></div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
