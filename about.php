<?php
require_once 'config/database.php';
session_start();
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section -->
<div class="position-relative bg-dark text-white overflow-hidden py-5">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to right, rgba(0,0,0,0.9), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center;"></div>
    <div class="container position-relative z-1 py-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-danger rounded-pill px-3 mb-3 fw-bold shadow-sm">MOKAS SEMARANG</span>
                <h1 class="display-3 fw-bold mb-4 lh-sm">Platform Jual Beli Mobil Bekas <span class="text-danger">Terpercaya</span> #1</h1>
                <p class="lead text-white-50 mb-5 w-75">Kami menghubungkan penjual dan pembeli secara langsung dengan transparansi penuh. Tanpa perantara, tanpa biaya tersembunyi, dan terverifikasi.</p>
                <div class="d-flex gap-3">
                    <a href="search.php" class="btn btn-danger btn-lg rounded-pill px-5 fw-bold shadow hover-scale">Cari Mobil</a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold hover-scale">Hubungi Kami</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <!-- Floating Card Effect -->
                <div class="card border border-white border-opacity-25 rounded-5 shadow-2xl bg-dark bg-opacity-50 backdrop-blur-xl text-white p-4 floating-card">
                    <div class="d-flex align-items-center mb-4 feature-row p-3 rounded-4 transition-all">
                        <div class="icon-box bg-success bg-gradient shadow-lg shadow-success rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                            <i class="bi bi-shield-check fs-3 text-white"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">100% Terinspeksi</h5>
                            <small class="text-white-50 lh-sm d-block">Setiap unit melewati 150+ titik pengecekan ketat.</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center feature-row p-3 rounded-4 transition-all">
                        <div class="icon-box bg-primary bg-gradient shadow-lg shadow-primary rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                            <i class="bi bi-people-fill fs-3 text-white"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Transaksi Langsung</h5>
                            <small class="text-white-50 lh-sm d-block">Negosiasi langsung antara penjual & pembeli.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="bg-white py-5 border-bottom">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3 col-6">
                <h2 class="fw-bold text-dark display-5 mb-0">1.5k+</h2>
                <small class="text-muted fw-bold text-uppercase">Mobil Terjual</small>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="fw-bold text-dark display-5 mb-0">500+</h2>
                <small class="text-muted fw-bold text-uppercase">Penjual Aktif</small>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="fw-bold text-dark display-5 mb-0">98%</h2>
                <small class="text-muted fw-bold text-uppercase">Kepuasan Pelanggan</small>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="fw-bold text-dark display-5 mb-0">24/7</h2>
                <small class="text-muted fw-bold text-uppercase">Layanan Support</small>
            </div>
        </div>
    </div>
</div>

<!-- Why Choose Us -->
<div class="container py-5 my-5">
    <div class="text-center mb-5">
        <h6 class="text-danger fw-bold text-uppercase ls-2">Kenapa MOKAS?</h6>
        <h2 class="fw-bold display-6">Standar Baru Jual Beli Mobil</h2>
        <div class="bg-danger mx-auto mt-3 rounded-pill" style="width: 60px; height: 4px;"></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100 border-0 shadow-hover rounded-4 p-4 text-center transition-all bg-light">
                <div class="bg-white rounded-circle shadow-sm mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="bi bi-search fs-2 text-danger"></i>
                </div>
                <h4 class="fw-bold mb-3">Inspeksi Transparan</h4>
                <p class="text-muted mb-0">Laporan kondisi mobil yang jujur dan mendetail. Kami tidak menyembunyikan kekurangan, sehingga Anda tahu persis apa yang Anda beli.</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100 border-0 shadow-hover rounded-4 p-4 text-center transition-all bg-light">
                <div class="bg-white rounded-circle shadow-sm mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="bi bi-wallet2 fs-2 text-primary"></i>
                </div>
                <h4 class="fw-bold mb-3">Harga Fair & Jujur</h4>
                <p class="text-muted mb-0">Tanpa markup harga showroom. Penjual menentukan harga, pembeli menawar langsung. Kami hanya memfasilitasi pertemuan yang aman.</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100 border-0 shadow-hover rounded-4 p-4 text-center transition-all bg-light">
                <div class="bg-white rounded-circle shadow-sm mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="bi bi-shield-lock fs-2 text-success"></i>
                </div>
                <h4 class="fw-bold mb-3">Aman & Nyaman</h4>
                <p class="text-muted mb-0">Tim verifier kami siap mendampingi saat pengecekan unit dan transaksi, memastikan dokumen sah dan fisik kendaraan sesuai.</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container mb-5">
    <div class="bg-danger rounded-5 p-5 position-relative overflow-hidden shadow-lg text-white">
        <!-- Decoration Circles -->
        <div class="position-absolute top-0 start-0 translate-middle bg-dark opacity-25 rounded-circle" style="width: 300px; height: 300px;"></div>
        <div class="position-absolute bottom-0 end-0 translate-middle-x bg-dark opacity-10 rounded-circle" style="width: 200px; height: 200px;"></div>
        
        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-8 mb-4 mb-lg-0 text-center text-lg-start">
                <h2 class="fw-bold mb-2">Punya Mobil Nganggur di Garasi?</h2>
                <p class="lead opacity-90 mb-0">Jual di MOKAS sekarang. Proses cepat, harga pantas, dan langsung cair.</p>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <a href="jual.php" class="btn btn-light text-danger btn-lg rounded-pill fw-bold px-5 shadow-sm hover-scale">
                    <i class="bi bi-plus-circle me-2"></i> Pasang Iklan Gratis
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.backdrop-blur {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}
.backdrop-blur-xl {
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
}
.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}
.shadow-success {
    box-shadow: 0 10px 15px -3px rgba(25, 135, 84, 0.4);
}
.shadow-primary {
    box-shadow: 0 10px 15px -3px rgba(13, 110, 253, 0.4);
}
.floating-card {
    animation: float 6s ease-in-out infinite;
}
.feature-row:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateX(5px);
}
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0px); }
}
.shadow-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.1) !important;
}
.transition-all {
    transition: all 0.3s ease;
}
.ls-2 {
    letter-spacing: 2px;
}
</style>

<?php include 'includes/footer.php'; ?>
