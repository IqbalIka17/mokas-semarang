<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'verifier') {
    header("Location: ../login.php");
    exit;
}

$car_id = $_GET['id'];
$stmt = $pdo->prepare("
    SELECT c.*, u.username, u.phone, u.email, u.address
    FROM cars c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.id = ?
");
$stmt->execute([$car_id]);
$car = $stmt->fetch();

if (!$car) {
    die("Car not found");
}

// Fetch Car Images
$stmt_images = $pdo->prepare("SELECT image_path FROM car_images WHERE car_id = ? ORDER BY is_primary DESC");
$stmt_images->execute([$car_id]);
$car_images = $stmt_images->fetchAll(PDO::FETCH_COLUMN);

// Calculate Market Price Analysis (Internal DB)
// Menggunakan LOWER() untuk pencarian case-insensitive agar "Toyota" dan "toyota" dianggap sama
$stmt_avg = $pdo->prepare("
    SELECT AVG(price) as avg_price, MIN(price) as min_price, MAX(price) as max_price, COUNT(*) as count 
    FROM cars 
    WHERE LOWER(brand) = LOWER(?) 
    AND LOWER(model) = LOWER(?) 
    AND year = ? 
    AND id != ? 
    AND status != 'rejected'
");
$stmt_avg->execute([$car['brand'], $car['model'], $car['year'], $car_id]);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $condition_report = $_POST['condition_report'];
    $documents_valid = isset($_POST['documents_valid']) ? 1 : 0;
    $price_valid = isset($_POST['price_valid']) ? 1 : 0;
    $result = $_POST['result']; // pass or fail
    
    // Insert Inspection
    $stmt = $pdo->prepare("INSERT INTO inspections (car_id, verifier_id, condition_report, documents_valid, price_valid, result) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$car_id, $_SESSION['user_id'], $condition_report, $documents_valid, $price_valid, $result]);
    
    // Update Car Status
    $new_status = ($result == 'pass') ? 'verified' : 'rejected';
    $stmt_update = $pdo->prepare("UPDATE cars SET status = ? WHERE id = ?");
    $stmt_update->execute([$new_status, $car_id]);
    
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspeksi Mobil - MOKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .decision-card {
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid transparent;
        }
        .decision-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .decision-input:checked + .decision-card {
            border-color: currentColor;
            background-color: rgba(var(--bs-primary-rgb), 0.05);
        }
        .decision-input:checked + .decision-card.pass {
            border-color: #198754;
            background-color: rgba(25, 135, 84, 0.1);
        }
        .decision-input:checked + .decision-card.fail {
            border-color: #dc3545;
            background-color: rgba(220, 53, 69, 0.1);
        }
        .image-gallery {
            height: 300px;
            overflow: hidden;
            border-radius: 1rem;
            position: relative;
        }
        .image-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .doc-preview {
            height: 150px;
            background: #f8f9fa;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #dee2e6;
        }
        .doc-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s;
        }
        .doc-preview:hover img {
            transform: scale(1.05);
        }
        .validation-check:checked + .validation-card {
            border-color: #198754 !important;
            background-color: #f8fffb;
        }
        .validation-check:checked + .validation-card .icon-off {
            display: none !important;
        }
        .validation-check:checked + .validation-card .icon-on {
            display: block !important;
        }
        .validation-check:checked + .validation-card .badge-on {
            display: inline-block !important;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../index.php">
        <span class="text-white">MOKAS</span> <span class="text-danger">VERIFIER</span>
    </a>
    
    <div class="d-flex align-items-center">
        <div class="dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-white text-decoration-none" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="bg-secondary rounded-circle d-flex justify-content-center align-items-center text-white border border-light" style="width: 32px; height: 32px; font-size: 14px;">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item py-2" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger py-2" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inspeksi #<?php echo $car_id; ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Kolom Kiri: Detail Kendaraan & Dokumen -->
        <div class="col-lg-4">
            <!-- Car Header Card -->
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 position-relative">
                <div class="image-gallery bg-dark position-relative" style="height: 320px;">
                    <?php if (!empty($car_images)): ?>
                        <div id="carCarousel" class="carousel slide h-100" data-bs-ride="carousel">
                            <div class="carousel-inner h-100">
                                <?php foreach($car_images as $index => $img): ?>
                                    <div class="carousel-item h-100 <?php echo $index === 0 ? 'active' : ''; ?>">
                                        <img src="../<?php echo $img; ?>" alt="Car Image" class="d-block w-100 h-100" style="object-fit: cover;">
                                        <div class="position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                                            <h3 class="fw-bold text-white mb-1"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h3>
                                            <p class="text-white-50 mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo !empty($car['address']) ? htmlspecialchars($car['address']) : 'Semarang (Alamat belum diisi)'; ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if(count($car_images) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center h-100 text-white-50">
                            <i class="bi bi-car-front fs-1"></i>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <small class="text-muted d-block mb-1">Harga Penawaran</small>
                            <h2 class="text-danger fw-bold mb-0">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></h2>
                        </div>
                        <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-check-circle me-1"></i> Verified Seller</span>
                    </div>

                    <!-- Specs Grid -->
                    <div class="row g-2 mb-4">
                        <div class="col-4">
                            <div class="p-3 border rounded-4 text-center bg-light h-100">
                                <i class="bi bi-calendar4-week fs-4 text-primary mb-2 d-block"></i>
                                <span class="d-block small text-muted">Tahun</span>
                                <span class="fw-bold text-dark"><?php echo $car['year']; ?></span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 border rounded-4 text-center bg-light h-100">
                                <i class="bi bi-gear-wide-connected fs-4 text-primary mb-2 d-block"></i>
                                <span class="d-block small text-muted">Transmisi</span>
                                <span class="fw-bold text-dark"><?php echo $car['transmission']; ?></span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 border rounded-4 text-center bg-light h-100">
                                <i class="bi bi-speedometer2 fs-4 text-primary mb-2 d-block"></i>
                                <span class="d-block small text-muted">Kilometer</span>
                                <span class="fw-bold text-dark"><?php echo number_format($car['kilometers']); ?> km</span>
                            </div>
                        </div>
                    </div>

                    <!-- Seller Card -->
                    <div class="bg-white border rounded-4 p-3 shadow-sm">
                        <div class="d-flex align-items-center">
                            <div class="position-relative">
                                <div class="bg-dark rounded-circle text-white d-flex justify-content-center align-items-center" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                    <?php echo strtoupper(substr($car['username'], 0, 1)); ?>
                                </div>
                                <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle">
                                    <span class="visually-hidden">Online</span>
                                </span>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($car['username']); ?></h6>
                                <div class="small text-muted"><?php echo $car['email']; ?></div>
                            </div>
                            <a href="https://wa.me/<?php echo $car['phone']; ?>" target="_blank" class="btn btn-success rounded-pill px-4 fw-bold">
                                <i class="bi bi-whatsapp me-1"></i> Chat
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-folder-check me-2 text-primary"></i>Verifikasi Dokumen</h6>
                </div>
                <div class="card-body p-3">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="d-flex flex-column h-100">
                                <span class="small fw-bold text-muted mb-2">BPKB Asli</span>
                                <div class="doc-preview mb-2">
                                    <?php if(!empty($car['bpkb_image'])): ?>
                                        <a href="../<?php echo $car['bpkb_image']; ?>" target="_blank">
                                            <img src="../<?php echo $car['bpkb_image']; ?>" alt="BPKB">
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">Tidak ada foto</span>
                                    <?php endif; ?>
                                </div>
                                <?php if(!empty($car['bpkb_image'])): ?>
                                    <a href="../<?php echo $car['bpkb_image']; ?>" target="_blank" class="btn btn-outline-primary btn-sm w-100 mt-auto rounded-pill" style="font-size: 0.7rem;">Lihat Jelas</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex flex-column h-100">
                                <span class="small fw-bold text-muted mb-2">STNK Asli</span>
                                <div class="doc-preview mb-2">
                                    <?php if(!empty($car['stnk_image'])): ?>
                                        <a href="../<?php echo $car['stnk_image']; ?>" target="_blank">
                                            <img src="../<?php echo $car['stnk_image']; ?>" alt="STNK">
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">Tidak ada foto</span>
                                    <?php endif; ?>
                                </div>
                                <?php if(!empty($car['stnk_image'])): ?>
                                    <a href="../<?php echo $car['stnk_image']; ?>" target="_blank" class="btn btn-outline-primary btn-sm w-100 mt-auto rounded-pill" style="font-size: 0.7rem;">Lihat Jelas</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Form Inspeksi -->
        <div class="col-lg-8">
            <form method="POST" action="">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-dark text-white p-4">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-clipboard-data me-2"></i> Laporan Inspeksi</h5>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <!-- Section 1: Physical Check -->
                        <div class="mb-5">
                            <h6 class="fw-bold text-uppercase text-muted mb-3 small tracking-wide">1. Kondisi Fisik & Mekanis</h6>
                            <div class="form-floating">
                                <textarea class="form-control" name="condition_report" id="condition_report" style="height: 200px" required placeholder="Detail kondisi..."></textarea>
                                <label for="condition_report">Catatan Inspektur (Mesin, Bodi, Interior, dll)</label>
                            </div>
                            <div class="form-text text-muted mt-2"><i class="bi bi-info-circle"></i> Berikan deskripsi detail. Ini akan menjadi acuan utama.</div>
                        </div>

                        <hr class="my-5 opacity-10">

                        <!-- Section 2: Validation Checklist -->
                        <div class="mb-5">
                            <h6 class="fw-bold text-uppercase text-muted mb-3 small tracking-wide">2. Validasi Kriteria</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="checkbox" class="btn-check validation-check" id="documents_valid" name="documents_valid" autocomplete="off">
                                    <label class="btn btn-outline-secondary border-2 w-100 p-3 text-start rounded-4 d-flex align-items-center h-100 position-relative overflow-hidden validation-card" for="documents_valid">
                                        <div class="toggle-indicator me-3">
                                            <i class="bi bi-circle fs-3 text-muted icon-off"></i>
                                            <i class="bi bi-check-circle-fill fs-3 text-success icon-on d-none"></i>
                                        </div>
                                        <div>
                                            <span class="d-block fw-bold text-dark mb-1">Dokumen Valid</span>
                                            <span class="small text-muted">Nomor Rangka/Mesin cocok.</span>
                                        </div>
                                        <div class="status-badge position-absolute top-0 end-0 mt-2 me-2">
                                            <span class="badge bg-success bg-opacity-10 text-success d-none badge-on">Valid</span>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="checkbox" class="btn-check validation-check" id="price_valid" name="price_valid" autocomplete="off">
                                    <label class="btn btn-outline-secondary border-2 w-100 p-3 text-start rounded-4 d-flex align-items-center h-100 position-relative overflow-hidden validation-card" for="price_valid">
                                        <div class="toggle-indicator me-3">
                                            <i class="bi bi-circle fs-3 text-muted icon-off"></i>
                                            <i class="bi bi-check-circle-fill fs-3 text-success icon-on d-none"></i>
                                        </div>
                                        <div>
                                            <span class="d-block fw-bold text-dark mb-1">Harga Wajar</span>
                                            <span class="small text-muted">Sesuai harga pasar saat ini.</span>
                                        </div>
                                        <div class="status-badge position-absolute top-0 end-0 mt-2 me-2">
                                            <span class="badge bg-success bg-opacity-10 text-success d-none badge-on">Wajar</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5 opacity-10">

                        <!-- Section 4: Final Decision -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-uppercase text-muted mb-3 small tracking-wide">4. Keputusan Akhir</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="radio" class="btn-check decision-input" name="result" id="pass" value="pass" required>
                                    <label class="card p-4 text-center decision-card pass h-100 d-flex flex-column justify-content-center" for="pass">
                                        <i class="bi bi-patch-check-fill display-4 text-success mb-3"></i>
                                        <span class="h5 fw-bold text-success mb-1">LULUS</span>
                                        <span class="small text-muted">Mobil Layak Jual</span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="radio" class="btn-check decision-input" name="result" id="fail" value="fail">
                                    <label class="card p-4 text-center decision-card fail h-100 d-flex flex-column justify-content-center" for="fail">
                                        <i class="bi bi-x-circle-fill display-4 text-danger mb-3"></i>
                                        <span class="h5 fw-bold text-danger mb-1">TOLAK</span>
                                        <span class="small text-muted">Tidak Memenuhi Standar</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end align-items-center pt-4 border-top">
                            <a href="dashboard.php" class="text-muted text-decoration-none me-4 fw-bold">Batal</a>
                            <button type="submit" class="btn btn-dark btn-lg px-5 rounded-pill fw-bold">
                                Selesai & Simpan <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
