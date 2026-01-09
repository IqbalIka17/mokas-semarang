<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'verifier') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: history.php");
    exit;
}

$inspection_id = $_GET['id'];

// Fetch Inspection Detail
$stmt = $pdo->prepare("
    SELECT i.*, c.brand, c.model, c.year, c.price, c.transmission, c.kilometers, 
           u.username as seller_name, u.phone as seller_phone
    FROM inspections i
    JOIN cars c ON i.car_id = c.id
    JOIN users u ON c.user_id = u.id
    WHERE i.id = ? AND i.verifier_id = ?
");
$stmt->execute([$inspection_id, $_SESSION['user_id']]);
$data = $stmt->fetch();

if (!$data) {
    echo "Data inspeksi tidak ditemukan atau Anda tidak memiliki akses.";
    exit;
}

// Fetch Car Images
$stmt_img = $pdo->prepare("SELECT image_path FROM car_images WHERE car_id = ?");
$stmt_img->execute([$data['car_id']]);
$images = $stmt_img->fetchAll(PDO::FETCH_COLUMN);

// Parse Checklist (Stored as JSON or comma-separated in database ideally, but based on inspect.php structure, let's assume notes contain details or we just show the summary)
// Note: In a real app, you'd store the checklist items in a separate table 'inspection_items'. 
// For now, we will display the main info available in 'inspections' table.
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Inspeksi - Verifier MOKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex">
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4" style="margin-left: 280px;">
        <div class="container-fluid">
            <!-- Back Button -->
            <a href="history.php" class="text-decoration-none text-muted mb-3 d-inline-block fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
            </a>

            <!-- Header Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border mb-2">
                                ID Inspeksi: #<?php echo $data['id']; ?>
                            </span>
                            <h2 class="fw-bold mb-1"><?php echo htmlspecialchars($data['brand'] . ' ' . $data['model']); ?></h2>
                            <p class="text-muted mb-0">
                                <span class="me-3"><i class="bi bi-calendar4 me-1"></i> <?php echo $data['year']; ?></span>
                                <span class="me-3"><i class="bi bi-speedometer2 me-1"></i> <?php echo number_format($data['kilometers']); ?> km</span>
                                <span><i class="bi bi-gear me-1"></i> <?php echo $data['transmission']; ?></span>
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="d-flex flex-column align-items-end">
                                <span class="text-muted small mb-1">Status Inspeksi</span>
                                <?php if($data['result'] == 'pass'): ?>
                                    <h3 class="text-success fw-bold mb-0"><i class="bi bi-check-circle-fill me-2"></i>LULUS</h3>
                                <?php else: ?>
                                    <h3 class="text-danger fw-bold mb-0"><i class="bi bi-x-circle-fill me-2"></i>DITOLAK</h3>
                                <?php endif; ?>
                                <small class="text-muted mt-1">
                                    Diperiksa pada: <?php echo date('d M Y, H:i', strtotime($data['inspection_date'])); ?> WIB
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Left Column: Inspection Details -->
                <div class="col-lg-8">
                    <!-- Notes Section -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="fw-bold mb-0"><i class="bi bi-journal-text me-2 text-primary"></i>Catatan Verifier</h5>
                        </div>
                        <div class="card-body p-4">
                            <?php if(!empty($data['condition_report'])): ?>
                                <div class="bg-light p-3 rounded-3 border">
                                    <?php echo nl2br(htmlspecialchars($data['condition_report'])); ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted fst-italic mb-0">Tidak ada catatan tambahan.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Car Photos Gallery -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="fw-bold mb-0"><i class="bi bi-images me-2 text-danger"></i>Foto Dokumentasi</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <?php foreach($images as $img): ?>
                                    <div class="col-md-4 col-6">
                                        <div class="ratio ratio-4x3">
                                            <img src="../<?php echo $img; ?>" class="img-fluid rounded-3 object-fit-cover border" alt="Car Image" onclick="window.open(this.src)" style="cursor: pointer;">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Seller Info -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="fw-bold mb-0">Informasi Penjual</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 50px; height: 50px; font-size: 20px;">
                                    <i class="bi bi-person-fill text-secondary"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($data['seller_name']); ?></h6>
                                    <small class="text-muted">Pemilik Mobil</small>
                                </div>
                            </div>
                            <hr>
                            <div class="mb-3">
                                <label class="small text-muted fw-bold">Nomor Telepon</label>
                                <div class="d-flex align-items-center mt-1">
                                    <i class="bi bi-whatsapp text-success me-2"></i>
                                    <span class="fw-bold"><?php echo htmlspecialchars($data['seller_phone']); ?></span>
                                </div>
                            </div>
                            <div>
                                <label class="small text-muted fw-bold">Harga Penawaran</label>
                                <h5 class="text-danger fw-bold mt-1">Rp <?php echo number_format($data['price'], 0, ',', '.'); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
