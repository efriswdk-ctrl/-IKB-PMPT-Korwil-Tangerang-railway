<!-- Modal Pasang Aplikasi (PWA / APK / Desktop) -->
<div class="modal fade" id="modalInstallApp" tabindex="-1" aria-labelledby="modalInstallAppLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white border-0 py-3">
                <div class="d-flex align-items-center">
                    <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo" style="height:38px;width:38px;object-fit:contain;background:white;border-radius:50%;padding:2px;" class="me-2">
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-white" id="modalInstallAppLabel">Download Aplikasi IKB-PMPT</h6>
                        <small class="text-white-50">Tersedia untuk HP Android & Laptop Windows</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <ul class="nav nav-pills nav-fill mb-3 p-1 bg-light rounded-pill" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill fw-semibold py-2" id="pills-hp-tab" data-bs-toggle="pill" data-bs-target="#pills-hp" type="button" role="tab">
                            <i class="fab fa-android me-1 text-success"></i> Handphone (APK)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-semibold py-2" id="pills-desktop-tab" data-bs-toggle="pill" data-bs-target="#pills-desktop" type="button" role="tab">
                            <i class="fab fa-windows me-1 text-primary"></i> Laptop (.EXE)
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <!-- Tab HP (Android APK) -->
                    <div class="tab-pane fade show active text-center py-2" id="pills-hp" role="tabpanel">
                        <i class="fab fa-android fa-3x text-success mb-2"></i>
                        <h6 class="fw-bold mb-1">Aplikasi Android (.APK)</h6>
                        <p class="text-muted small mb-3">
                            File APK resmi IKB-PMPT Tangerang, langsung instal di HP Android tanpa Play Store.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="<?= BASE_URL ?>assets/apps/IKB-PMPT.apk" download="IKB-PMPT.apk" class="btn btn-success btn-lg fw-bold py-3 rounded-pill shadow-sm">
                                <i class="fas fa-download me-2"></i> Download IKB-PMPT.apk
                            </a>
                        </div>
                        <div class="mt-3 p-2 bg-light rounded-3 text-start small text-muted border">
                            <i class="fas fa-check-circle text-success me-1"></i> <strong>Cara Pasang:</strong> Download file <code>IKB-PMPT.apk</code> di atas, buka di HP Anda, lalu klik <strong>Instal</strong>.
                        </div>
                    </div>
                    <!-- Tab Desktop (Windows EXE) -->
                    <div class="tab-pane fade text-center py-2" id="pills-desktop" role="tabpanel">
                        <i class="fab fa-windows fa-3x text-primary mb-2"></i>
                        <h6 class="fw-bold mb-1">Aplikasi Desktop Windows</h6>
                        <p class="text-muted small mb-3">
                            Software desktop Windows, langsung jalan mandiri tanpa tab browser.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="<?= BASE_URL ?>assets/apps/IKB-PMPT-Windows.zip" download="IKB-PMPT-Windows.zip" class="btn btn-primary btn-lg fw-bold py-3 rounded-pill shadow-sm">
                                <i class="fas fa-download me-2"></i> Download IKB-PMPT (Windows App)
                            </a>
                        </div>
                        <div class="mt-3 p-2 bg-light rounded-3 text-start small text-muted border">
                            <i class="fas fa-check-circle text-primary me-1"></i> <strong>Cara Pasang:</strong> Download file di atas, ekstrak ZIP, lalu klik 2x <code>IKB-PMPT.exe</code> untuk membuka aplikasi.
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-2 justify-content-center">
                <small class="text-muted">IKB-PMPT Korwil Tangerang &copy; 2026</small>
            </div>
        </div>
    </div>
</div>
