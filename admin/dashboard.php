<?php
require_once '../config/database.php';
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// 1. Fetch Key Stats
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetchColumn();
$total_cars = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$active_subs = $pdo->query("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'")->fetchColumn();
$pending_inspections = $pdo->query("SELECT COUNT(*) FROM cars WHERE status = 'pending'")->fetchColumn();

// 2. Calculate Estimated Revenue
// A. From Subscriptions
$subs_query = "
    SELECT SUM(
        CASE 
            WHEN package_type = 'Silver' THEN 150000 
            WHEN package_type = 'Gold' THEN 300000 
            WHEN package_type = 'Platinum' THEN 500000 
            ELSE 0 
        END
    ) FROM subscriptions WHERE status = 'active'
";
$subs_revenue = $pdo->query($subs_query)->fetchColumn() ?: 0;

// B. From Transaction Commissions
$comm_revenue = $pdo->query("SELECT SUM(commission) FROM bookings WHERE status = 'completed'")->fetchColumn() ?: 0;

// Total Revenue
$total_revenue = $subs_revenue + $comm_revenue;


// 3. Recent Users
$recent_users = $pdo->query("SELECT id, username, email, role, phone, address, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MOKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="d-flex">
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4" style="margin-left: 280px;">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Dashboard Overview</h2>
                    <p class="text-muted mb-0">Selamat datang kembali, Admin!</p>
                </div>
                <button class="btn btn-white border shadow-sm rounded-pill px-3">
                    <i class="bi bi-calendar-event me-2"></i> <?php echo date('d F Y'); ?>
                </button>
            </div>

            <!-- Stats Row -->
            <div class="row g-3 mb-4">
        <!-- Revenue -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title mb-0">Total Pendapatan</h6>
                        <i class="bi bi-cash-stack fs-4 opacity-50"></i>
                    </div>
                    <h3 class="fw-bold mb-0">Rp <?php echo number_format($total_revenue ?? 0, 0, ',', '.'); ?></h3>
                    <small class="opacity-75">Langganan & Komisi</small>
                </div>
            </div>
        </div>
        <!-- Users -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title mb-0 text-muted">Total User</h6>
                        <i class="bi bi-people fs-4 text-primary"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($total_users); ?></h3>
                    <small class="text-success"><i class="bi bi-arrow-up-short"></i> Active Users</small>
                </div>
            </div>
        </div>
        <!-- Cars -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title mb-0 text-muted">Total Mobil</h6>
                        <i class="bi bi-car-front-fill fs-4 text-danger"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($total_cars); ?></h3>
                    <small class="text-muted">Terdaftar di sistem</small>
                </div>
            </div>
        </div>
        <!-- Pending Actions -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-warning bg-opacity-10">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title mb-0 text-warning fw-bold">Perlu Inspeksi</h6>
                        <i class="bi bi-clipboard-check fs-4 text-warning"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($pending_inspections); ?></h3>
                    <small class="text-muted">Menunggu verifikasi</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Recent Users -->
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Pengguna Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Username</th>
                                    <th>Role</th>
                                    <th>Email</th>
                                    <th>Terdaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_users as $u): ?>
                                <tr>
                                    <td class="ps-4 fw-bold">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle d-flex justify-content-center align-items-center text-secondary me-2 border" style="width: 32px; height: 32px;">
                                                <?php echo strtoupper(substr($u['username'], 0, 1)); ?>
                                            </div>
                                            <?php echo htmlspecialchars($u['username']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                            $badge_color = 'secondary';
                                            if($u['role'] == 'seller') $badge_color = 'primary';
                                            if($u['role'] == 'dealer') $badge_color = 'warning text-dark';
                                            if($u['role'] == 'verifier') $badge_color = 'info text-dark';
                                        ?>
                                        <span class="badge bg-<?php echo $badge_color; ?> rounded-pill"><?php echo ucfirst($u['role']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td class="small text-muted"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#userModal<?php echo $u['id']; ?>">
                                            Detail
                                        </button>

                                        <!-- User Detail Modal (Enhanced Design) -->
                                        <div class="modal fade" id="userModal<?php echo $u['id']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                                                    <div class="row g-0">
                                                        <!-- Left Sidebar: Identity -->
                                                        <div class="col-md-5 bg-light d-flex flex-column align-items-center justify-content-center p-5 text-center border-end">
                                                            <div class="position-relative mb-4">
                                                                <div class="bg-white rounded-circle d-flex justify-content-center align-items-center text-dark shadow-sm" style="width: 120px; height: 120px; font-size: 3rem;">
                                                                    <?php echo strtoupper(substr($u['username'], 0, 1)); ?>
                                                                </div>
                                                                <span class="position-absolute bottom-0 end-0 p-2 bg-success border border-light rounded-circle">
                                                                    <span class="visually-hidden">Active</span>
                                                                </span>
                                                            </div>
                                                            <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($u['username']); ?></h4>
                                                            <div class="mb-4">
                                                                <span class="badge bg-dark rounded-pill px-3 py-2 text-uppercase ls-1" style="font-size: 0.7rem;"><?php echo $u['role']; ?></span>
                                                            </div>
                                                            
                                                            <div class="w-100 mt-auto">
                                                                <div class="d-flex justify-content-between border-top pt-3 w-100">
                                                                    <div class="text-center w-50 border-end">
                                                                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.65rem;">ID User</small>
                                                                        <span class="fw-bold text-dark">#<?php echo $u['id']; ?></span>
                                                                    </div>
                                                                    <div class="text-center w-50">
                                                                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.65rem;">Bergabung</small>
                                                                        <span class="fw-bold text-dark"><?php echo date('d M Y', strtotime($u['created_at'])); ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Right Content: Details -->
                                                        <div class="col-md-7 p-5 bg-white position-relative text-start">
                                                            <button type="button" class="btn-close position-absolute top-0 end-0 m-4" data-bs-dismiss="modal"></button>
                                                            
                                                            <h6 class="text-uppercase text-muted fw-bold mb-4 ls-1 small text-start">Detail Kontak</h6>
                                                            
                                                            <div class="mb-4 w-100">
                                                                <label class="small text-muted fw-bold mb-1 d-block text-start">Email Address</label>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                                                                        <i class="bi bi-envelope"></i>
                                                                    </div>
                                                                    <span class="fw-medium text-dark"><?php echo htmlspecialchars($u['email']); ?></span>
                                                                </div>
                                                            </div>

                                                            <div class="mb-4 w-100">
                                                                <label class="small text-muted fw-bold mb-1 d-block text-start">Nomor Telepon</label>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-success bg-opacity-10 text-success rounded p-2 me-3">
                                                                        <i class="bi bi-telephone"></i>
                                                                    </div>
                                                                    <span class="fw-medium text-dark"><?php echo !empty($u['phone']) ? htmlspecialchars($u['phone']) : '<span class="text-muted">-</span>'; ?></span>
                                                                </div>
                                                            </div>

                                                            <div class="mb-4 w-100">
                                                                <label class="small text-muted fw-bold mb-1 d-block text-start">Alamat Lengkap</label>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-danger bg-opacity-10 text-danger rounded p-2 me-3 flex-shrink-0">
                                                                        <i class="bi bi-geo-alt"></i>
                                                                    </div>
                                                                    <span class="fw-medium text-dark lh-sm text-start"><?php echo !empty($u['address']) ? nl2br(htmlspecialchars($u['address'])) : '<span class="text-muted">-</span>'; ?></span>
                                                                </div>
                                                            </div>

                                                            <div class="mt-5 d-flex gap-2">
                                                                <a href="users.php?q=<?php echo urlencode($u['email']); ?>" class="btn btn-outline-dark rounded-pill px-4 btn-sm fw-bold">Kelola Pengguna Ini</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center py-3">
                    <a href="users.php" class="text-decoration-none fw-bold">Lihat Semua Pengguna</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
