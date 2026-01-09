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
    SELECT s.*, u.username, u.email, u.phone
    FROM subscriptions s
    JOIN users u ON s.user_id = u.id
    WHERE 1=1
";

$params = [];

if ($status_filter != 'all') {
    $sql .= " AND s.status = ?";
    $params[] = $status_filter;
}

if (!empty($search)) {
    $sql .= " AND (u.username LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY s.start_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$subs = $stmt->fetchAll();

// Stats
$total_active = $pdo->query("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'")->fetchColumn();
$total_revenue = 0; // In real app, calculate from transactions
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Langganan - Admin MOKAS</title>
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
                    <h2 class="fw-bold mb-0">Manajemen Langganan</h2>
                    <p class="text-muted mb-0">Pantau pengguna yang berlangganan paket premium.</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center flex-shrink-0 me-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-check-circle-fill fs-4"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 lh-1"><?php echo $total_active; ?></h3>
                                <small class="text-muted text-uppercase fw-bold ls-1" style="font-size: 0.65rem;">Langganan Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Add more stats if needed -->
            </div>

            <!-- Filters & Search -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <ul class="nav nav-pills nav-fill gap-2 p-1 bg-light rounded-pill">
                            <li class="nav-item">
                                <a href="?status=all" class="nav-link rounded-pill <?php echo $status_filter == 'all' ? 'active bg-white text-dark shadow-sm' : 'text-muted'; ?> fw-bold small px-4">Semua</a>
                            </li>
                            <li class="nav-item">
                                <a href="?status=active" class="nav-link rounded-pill <?php echo $status_filter == 'active' ? 'active bg-white text-dark shadow-sm' : 'text-muted'; ?> fw-bold small px-4">Aktif</a>
                            </li>
                            <li class="nav-item">
                                <a href="?status=expired" class="nav-link rounded-pill <?php echo $status_filter == 'expired' ? 'active bg-white text-dark shadow-sm' : 'text-muted'; ?> fw-bold small px-4">Kadaluarsa</a>
                            </li>
                        </ul>
                        
                        <form class="d-flex" method="GET">
                            <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" name="q" class="form-control border-start-0 rounded-end-pill" placeholder="Cari user..." value="<?php echo htmlspecialchars($search); ?>">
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
                                    <th class="ps-4 py-3">Pengguna</th>
                                    <th>Paket</th>
                                    <th>Masa Berlaku</th>
                                    <th>Status</th>
                                    <th>Kontak</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($subs) > 0): ?>
                                    <?php foreach($subs as $sub): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle text-center me-3 border d-flex justify-content-center align-items-center fw-bold text-secondary" style="width: 40px; height: 40px;">
                                                        <?php echo strtoupper(substr($sub['username'], 0, 1)); ?>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($sub['username']); ?></div>
                                                        <div class="small text-muted">ID: #<?php echo $sub['user_id']; ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php 
                                                    $pkg_class = 'secondary';
                                                    if($sub['package_type'] == 'Silver') $pkg_class = 'secondary';
                                                    if($sub['package_type'] == 'Gold') $pkg_class = 'warning text-dark';
                                                    if($sub['package_type'] == 'Platinum') $pkg_class = 'info text-white';
                                                ?>
                                                <span class="badge bg-<?php echo $pkg_class; ?> rounded-pill px-3"><?php echo $sub['package_type']; ?></span>
                                            </td>
                                            <td>
                                                <div class="small">
                                                    <div class="text-success fw-bold"><i class="bi bi-calendar-check me-1"></i> <?php echo date('d M Y', strtotime($sub['start_date'])); ?></div>
                                                    <div class="text-danger fw-bold"><i class="bi bi-calendar-x me-1"></i> <?php echo date('d M Y', strtotime($sub['end_date'])); ?></div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if($sub['status'] == 'active'): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                                                        <i class="bi bi-check-circle-fill me-1"></i> Aktif
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3 py-2">
                                                        <i class="bi bi-x-circle-fill me-1"></i> Expired
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="small text-muted">
                                                    <div><i class="bi bi-envelope me-1"></i> <?php echo htmlspecialchars($sub['email']); ?></div>
                                                    <?php if(!empty($sub['phone'])): ?>
                                                        <div><i class="bi bi-telephone me-1"></i> <?php echo htmlspecialchars($sub['phone']); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" style="width: 150px; opacity: 0.5;">
                                            <p class="text-muted mt-3 mb-0">Belum ada data langganan.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
