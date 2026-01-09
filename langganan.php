<?php
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5">Tingkatkan Penjualan Anda</h1>
        <p class="lead text-muted">Pilih paket langganan yang sesuai untuk menjangkau lebih banyak pembeli potensial.</p>
    </div>

    <div class="row justify-content-center align-items-stretch g-4">
        <!-- Silver -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 hover-up">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-4">
                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 mb-3">STARTER</span>
                        <h3 class="fw-bold mb-0">Silver</h3>
                    </div>
                    <div class="mb-4">
                        <h2 class="fw-bold display-4 mb-0">Rp 150k</h2>
                        <span class="text-muted">/ bulan</span>
                    </div>
                    <ul class="list-unstyled mb-5 flex-grow-1">
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2"></i> Max 5 Mobil</li>
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2"></i> Rekomendasi 14 Hari</li>
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2"></i> Support Standar</li>
                        <li class="mb-3 d-flex align-items-center text-muted"><i class="bi bi-x-circle-fill me-2"></i> Verified Seller Badge</li>
                        <li class="mb-3 d-flex align-items-center text-muted"><i class="bi bi-x-circle-fill me-2"></i> Prioritas Support</li>
                    </ul>
                    <a href="pembayaran.php?plan=silver" class="btn btn-outline-dark btn-lg w-100 rounded-pill fw-bold">Pilih Silver</a>
                </div>
            </div>
        </div>
        
        <!-- Gold (Recommended) -->
        <div class="col-md-4">
            <div class="card h-100 shadow border-0 position-relative transform-scale">
                <div class="position-absolute top-0 start-50 translate-middle">
                    <span class="badge bg-danger rounded-pill px-4 py-2 shadow-sm">PALING LARIS</span>
                </div>
                <div class="card-body p-5 d-flex flex-column bg-dark text-white rounded-3">
                    <div class="mb-4">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">BEST VALUE</span>
                        <h3 class="fw-bold mb-0 text-warning">Gold</h3>
                    </div>
                    <div class="mb-4">
                        <h2 class="fw-bold display-4 mb-0">Rp 300k</h2>
                        <span class="text-white-50">/ bulan</span>
                    </div>
                    <ul class="list-unstyled mb-5 flex-grow-1">
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-warning me-2"></i> Max 15 Mobil</li>
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-warning me-2"></i> Rekomendasi 30 Hari</li>
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-warning me-2"></i> Badge Verified Seller</li>
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-warning me-2"></i> Prioritas Support</li>
                        <li class="mb-3 d-flex align-items-center text-white-50"><i class="bi bi-x-circle-fill me-2"></i> Dedicated Account Manager</li>
                    </ul>
                    <a href="pembayaran.php?plan=gold" class="btn btn-warning btn-lg w-100 rounded-pill fw-bold text-dark">Pilih Gold</a>
                </div>
            </div>
        </div>
        
        <!-- Platinum -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 hover-up">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-4">
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 mb-3">PROFESSIONAL</span>
                        <h3 class="fw-bold mb-0">Platinum</h3>
                    </div>
                    <div class="mb-4">
                        <h2 class="fw-bold display-4 mb-0">Rp 500k</h2>
                        <span class="text-muted">/ bulan</span>
                    </div>
                    <ul class="list-unstyled mb-5 flex-grow-1">
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2"></i> Max 30 Mobil</li>
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2"></i> Rekomendasi 30 Hari</li>
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2"></i> Badge Verified Seller</li>
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2"></i> Prioritas Support</li>
                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2"></i> Dedicated Account Manager</li>
                    </ul>
                    <a href="pembayaran.php?plan=platinum" class="btn btn-outline-danger btn-lg w-100 rounded-pill fw-bold">Pilih Platinum</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5 pt-4 border-top">
        <div class="col-12 text-center">
            <h4 class="fw-bold mb-3">Mengapa Berlangganan?</h4>
        </div>
        <div class="col-md-4 text-center p-3">
            <i class="bi bi-graph-up-arrow fs-1 text-danger mb-3"></i>
            <h5>Jangkauan Lebih Luas</h5>
            <p class="text-muted">Mobil Anda akan muncul di halaman depan dan rekomendasi pencarian.</p>
        </div>
        <div class="col-md-4 text-center p-3">
            <i class="bi bi-patch-check-fill fs-1 text-danger mb-3"></i>
            <h5>Lebih Terpercaya</h5>
            <p class="text-muted">Badge Verified Seller meningkatkan kepercayaan calon pembeli.</p>
        </div>
        <div class="col-md-4 text-center p-3">
            <i class="bi bi-headset fs-1 text-danger mb-3"></i>
            <h5>Bantuan Prioritas</h5>
            <p class="text-muted">Dapatkan bantuan teknis lebih cepat dari tim support kami.</p>
        </div>
    </div>
</div>

<style>
.hover-up {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-up:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
.transform-scale {
    transform: scale(1.05);
    z-index: 10;
}
@media (max-width: 768px) {
    .transform-scale {
        transform: scale(1);
        z-index: 1;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
