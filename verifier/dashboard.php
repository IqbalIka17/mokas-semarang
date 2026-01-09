<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'verifier') {
    header("Location: ../login.php");
    exit;
}

// Stats Queries
$pending_count = $pdo->query("SELECT COUNT(*) FROM cars WHERE status = 'pending'")->fetchColumn();
$my_inspections_count = $pdo->prepare("SELECT COUNT(*) FROM inspections WHERE verifier_id = ?");
$my_inspections_count->execute([$_SESSION['user_id']]);
$completed_inspections = $my_inspections_count->fetchColumn();

// Fetch Pending Cars
$stmt = $pdo->query("
    SELECT c.*, u.username, u.phone, u.email
    FROM cars c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.status = 'pending' 
    ORDER BY c.created_at ASC
");
$pending_cars = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifier Dashboard - MOKAS</title>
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
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Dashboard Inspeksi</h2>
                    <p class="text-muted mb-0">Selamat bekerja, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
                </div>
                <div class="d-flex gap-3">
                    <div class="card border-0 shadow-sm rounded-4 px-4 py-3 d-flex flex-row align-items-center bg-warning bg-opacity-10">
                        <div class="bg-white rounded-circle p-2 me-3 shadow-sm d-flex justify-content-center align-items-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-clock-history text-warning fs-5"></i>
                        </div>
                        <div>
                            <span class="d-block text-muted small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Pending</span>
                            <span class="fs-4 fw-bold text-dark lh-1"><?php echo $pending_count; ?></span>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm rounded-4 px-4 py-3 d-flex flex-row align-items-center bg-success bg-opacity-10">
                        <div class="bg-white rounded-circle p-2 me-3 shadow-sm d-flex justify-content-center align-items-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-check-lg text-success fs-4"></i>
                        </div>
                        <div>
                            <span class="d-block text-muted small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Selesai</span>
                            <span class="fs-4 fw-bold text-dark lh-1"><?php echo $completed_inspections; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Task List -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="fw-bold mb-0"><i class="bi bi-list-task me-2 text-danger"></i>Antrian Verifikasi Mobil</h5>
                        </div>
                        <div class="card-body p-0">
                            <?php if(count($pending_cars) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light text-secondary small text-uppercase">
                                            <tr>
                                                <th class="ps-4 py-3">Kendaraan</th>
                                                <th>Penjual</th>
                                                <th>Harga</th>
                                                <th>Tanggal Masuk</th>
                                                <th class="text-end pe-4">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($pending_cars as $car): ?>
                                                <tr>
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-light rounded-3 d-flex justify-content-center align-items-center text-secondary me-3 border" style="width: 48px; height: 48px;">
                                                                <i class="bi bi-car-front-fill fs-5"></i>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></div>
                                                                <div class="small text-muted">
                                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border me-1"><?php echo $car['year']; ?></span>
                                                                    <?php echo $car['transmission']; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-light rounded-circle text-center me-2" style="width: 24px; height: 24px; line-height: 24px; font-size: 10px;">
                                                                <?php echo strtoupper(substr($car['username'], 0, 1)); ?>
                                                            </div>
                                                            <span class="fw-bold text-dark small"><?php echo htmlspecialchars($car['username']); ?></span>
                                                        </div>
                                                        <div class="small text-muted ms-4 ps-1"><i class="bi bi-whatsapp me-1"></i> <?php echo $car['phone']; ?></div>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold text-danger">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="small text-muted">
                                                            <i class="bi bi-calendar3 me-1"></i> <?php echo date('d M Y', strtotime($car['created_at'])); ?>
                                                        </div>
                                                        <div class="small text-danger fw-bold">
                                                            <?php 
                                                                $days = (time() - strtotime($car['created_at'])) / (60 * 60 * 24);
                                                                if($days < 1) echo "Baru saja";
                                                                else echo round($days) . " hari yang lalu";
                                                            ?>
                                                        </div>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <a href="inspect.php?id=<?php echo $car['id']; ?>" class="btn btn-danger rounded-pill btn-sm px-3 fw-bold shadow-sm">
                                                            <i class="bi bi-search me-1"></i> Inspeksi
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5 my-5">
                                    <div class="mb-4">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex justify-content-center align-items-center" style="width: 120px; height: 120px;">
                                            <i class="bi bi-check-lg text-success display-1"></i>
                                        </div>
                                    </div>
                                    <h3 class="fw-bold text-dark mb-2">Semua Beres!</h3>
                                    <p class="text-muted fs-5 fw-light">Tidak ada antrian mobil yang perlu diverifikasi saat ini.</p>
                                    <button class="btn btn-outline-success rounded-pill px-4 mt-3" onclick="location.reload()">
                                        <i class="bi bi-arrow-clockwise me-2"></i> Segarkan Data
                                    </button>
                                </div>
                            <?php endif; ?>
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
