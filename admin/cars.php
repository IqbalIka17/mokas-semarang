<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Search & Filter Logic
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

$sql = "
    SELECT c.*, u.username as seller_name, u.role as seller_role
    FROM cars c
    JOIN users u ON c.user_id = u.id
    WHERE 1=1
";

$params = [];

if ($status_filter != 'all') {
    $sql .= " AND c.status = ?";
    $params[] = $status_filter;
}

if (!empty($search)) {
    $sql .= " AND (c.brand LIKE ? OR c.model LIKE ? OR u.username LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

// Count stats
$total_all = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$total_available = $pdo->query("SELECT COUNT(*) FROM cars WHERE status = 'verified'")->fetchColumn();
$total_sold = $pdo->query("SELECT COUNT(*) FROM cars WHERE status = 'sold'")->fetchColumn();
$total_pending = $pdo->query("SELECT COUNT(*) FROM cars WHERE status = 'pending'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Mobil - Admin MOKAS</title>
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
                    <h2 class="fw-bold mb-0">Daftar Mobil</h2>
                    <p class="text-muted mb-0">Kelola seluruh inventaris kendaraan di platform.</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center flex-shrink-0 me-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-car-front-fill fs-4"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 lh-1"><?php echo $total_all; ?></h3>
                                <small class="text-muted text-uppercase fw-bold ls-1" style="font-size: 0.65rem;">Total Unit</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center flex-shrink-0 me-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-check-circle-fill fs-4"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 lh-1"><?php echo $total_available; ?></h3>
                                <small class="text-muted text-uppercase fw-bold ls-1" style="font-size: 0.65rem;">Tersedia</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex justify-content-center align-items-center flex-shrink-0 me-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-hourglass-split fs-4"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 lh-1"><?php echo $total_pending; ?></h3>
                                <small class="text-muted text-uppercase fw-bold ls-1" style="font-size: 0.65rem;">Menunggu Verifikasi</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                        <div class="d-flex align-items-center">
                            <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex justify-content-center align-items-center flex-shrink-0 me-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-bag-check-fill fs-4"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 lh-1"><?php echo $total_sold; ?></h3>
                                <small class="text-muted text-uppercase fw-bold ls-1" style="font-size: 0.65rem;">Terjual</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters & Search -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <ul class="nav nav-pills nav-fill gap-2 p-1 bg-light rounded-pill" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="?status=all" class="nav-link rounded-pill <?php echo $status_filter == 'all' ? 'active bg-white text-dark shadow-sm' : 'text-muted'; ?> fw-bold small px-4">Semua</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="?status=verified" class="nav-link rounded-pill <?php echo $status_filter == 'verified' ? 'active bg-white text-dark shadow-sm' : 'text-muted'; ?> fw-bold small px-4">Tersedia</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="?status=pending" class="nav-link rounded-pill <?php echo $status_filter == 'pending' ? 'active bg-white text-dark shadow-sm' : 'text-muted'; ?> fw-bold small px-4">Pending</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="?status=sold" class="nav-link rounded-pill <?php echo $status_filter == 'sold' ? 'active bg-white text-dark shadow-sm' : 'text-muted'; ?> fw-bold small px-4">Terjual</a>
                            </li>
                        </ul>
                        
                        <form class="d-flex" method="GET">
                            <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" name="q" class="form-control border-start-0 rounded-end-pill" placeholder="Cari mobil, brand, atau penjual..." value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary text-uppercase small fw-bold">
                                <tr>
                                    <th class="ps-4 py-3">Kendaraan</th>
                                    <th>Penjual</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Tanggal Masuk</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($cars) > 0): ?>
                                    <?php foreach($cars as $car): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-3 d-flex justify-content-center align-items-center text-secondary me-3 border" style="width: 48px; height: 48px;">
                                                        <i class="bi bi-car-front-fill fs-5"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></div>
                                                        <div class="small text-muted">
                                                            <span class="badge bg-white border text-dark me-1"><?php echo $car['year']; ?></span>
                                                            <?php echo $car['transmission']; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle text-center me-2 border" style="width: 28px; height: 28px; line-height: 28px; font-size: 12px;">
                                                        <?php echo strtoupper(substr($car['seller_name'], 0, 1)); ?>
                                                    </div>
                                                    <div>
                                                        <span class="fw-bold text-dark small d-block"><?php echo htmlspecialchars($car['seller_name']); ?></span>
                                                        <span class="badge bg-light text-muted border rounded-pill" style="font-size: 0.6rem;"><?php echo ucfirst($car['seller_role']); ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-dark">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></span>
                                            </td>
                                            <td>
                                                <?php 
                                                    $status_class = 'secondary';
                                                    $status_text = 'Unknown';
                                                    $status_icon = 'question-circle';

                                                    if($car['status'] == 'verified') {
                                                        $status_class = 'success';
                                                        $status_text = 'Tersedia';
                                                        $status_icon = 'check-circle-fill';
                                                    } elseif($car['status'] == 'pending') {
                                                        $status_class = 'warning text-dark';
                                                        $status_text = 'Pending';
                                                        $status_icon = 'hourglass-split';
                                                    } elseif($car['status'] == 'sold') {
                                                        $status_class = 'secondary';
                                                        $status_text = 'Terjual';
                                                        $status_icon = 'bag-check-fill';
                                                    }
                                                ?>
                                                <span class="badge bg-<?php echo $status_class; ?> bg-opacity-10 text-<?php echo str_replace(' text-dark', '', $status_class); ?> border border-<?php echo str_replace(' text-dark', '', $status_class); ?> rounded-pill px-3 py-2">
                                                    <i class="bi bi-<?php echo $status_icon; ?> me-1"></i> <?php echo $status_text; ?>
                                                </span>
                                            </td>
                                            <td class="small text-muted">
                                                <?php echo date('d M Y', strtotime($car['created_at'])); ?>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light border rounded-pill px-3 text-muted" type="button" data-bs-toggle="dropdown">
                                                        <i class="bi bi-three-dots"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4">
                                                        <li>
                                                            <a class="dropdown-item py-2" href="../detail.php?id=<?php echo $car['id']; ?>" target="_blank">
                                                                <i class="bi bi-eye me-2 text-primary"></i> Lihat Detail
                                                            </a>
                                                        </li>
                                                        <?php if($car['status'] == 'pending'): ?>
                                                            <li>
                                                                <a class="dropdown-item py-2" href="../verifier/inspect.php?id=<?php echo $car['id']; ?>">
                                                                    <i class="bi bi-shield-check me-2 text-warning"></i> Inspeksi
                                                                </a>
                                                            </li>
                                                        <?php endif; ?>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item py-2 text-danger" href="#" onclick="return confirm('Hapus mobil ini secara permanen?')">
                                                                <i class="bi bi-trash me-2"></i> Hapus Mobil
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" style="width: 150px; opacity: 0.5;">
                                            <p class="text-muted mt-3 mb-0">Tidak ada data mobil ditemukan.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
                    <small class="text-muted">Menampilkan <?php echo count($cars); ?> data</small>
                    <!-- Pagination could be added here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
