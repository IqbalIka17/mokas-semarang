<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'verifier') {
    header("Location: ../login.php");
    exit;
}

// Handle Take Task Action
if (isset($_POST['take_task']) && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];
    $verifier_id = $_SESSION['user_id'];
    
    $update = $pdo->prepare("UPDATE bookings SET verifier_id = ? WHERE id = ? AND verifier_id IS NULL");
    if ($update->execute([$verifier_id, $booking_id])) {
        // Redirect to task detail page
        header("Location: task_detail.php?id=" . $booking_id);
        exit;
    } else {
        $error = "Gagal mengambil tugas atau tugas sudah diambil orang lain.";
    }
}

// Fetch My Tasks (Taken by me)
$stmt_my = $pdo->prepare("
    SELECT b.*, 
           c.brand, c.model, c.year, 
           buyer.username as buyer_name, buyer.phone as buyer_phone,
           seller.username as seller_name, seller.phone as seller_phone
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    JOIN users buyer ON b.user_id = buyer.id
    JOIN users seller ON c.user_id = seller.id
    WHERE b.status = 'confirmed' AND b.verifier_id = ?
    ORDER BY b.booking_date ASC, b.booking_time ASC
");
$stmt_my->execute([$_SESSION['user_id']]);
$my_tasks = $stmt_my->fetchAll();

// Fetch Available Tasks (No verifier yet)
$stmt_avail = $pdo->query("
    SELECT b.*, 
           c.brand, c.model, c.year, 
           buyer.username as buyer_name, buyer.phone as buyer_phone,
           seller.username as seller_name, seller.phone as seller_phone
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    JOIN users buyer ON b.user_id = buyer.id
    JOIN users seller ON c.user_id = seller.id
    WHERE b.status = 'confirmed' AND b.verifier_id IS NULL
    ORDER BY b.booking_date ASC, b.booking_time ASC
");
$available_tasks = $stmt_avail->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pendampingan - Verifier MOKAS</title>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Jadwal Transaksi</h2>
                    <p class="text-muted mb-0">Kelola tugas pendampingan transaksi Anda.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="transaction_history.php" class="btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-clock-history me-2"></i> Riwayat
                    </a>
                    <button class="btn btn-outline-dark rounded-pill" onclick="location.reload()">
                        <i class="bi bi-arrow-clockwise me-2"></i> Refresh
                    </button>
                </div>
            </div>

            <!-- My Active Tasks -->
            <?php if(count($my_tasks) > 0): ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-primary bg-opacity-10 border-primary border">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                        <h5 class="fw-bold text-primary"><i class="bi bi-person-check-fill me-2"></i>Tugas Saya (Aktif)</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 bg-transparent">
                                <thead class="text-secondary small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3">Waktu</th>
                                        <th>Kendaraan</th>
                                        <th>Pihak Terkait</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($my_tasks as $t): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark"><?php echo date('d M Y', strtotime($t['booking_date'])); ?></div>
                                                <div class="small text-danger fw-bold">
                                                    <i class="bi bi-clock me-1"></i> <?php echo date('H:i', strtotime($t['booking_time'])); ?> WIB
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($t['brand'] . ' ' . $t['model']); ?></div>
                                                <div class="small text-muted"><?php echo $t['year']; ?></div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-3 small">
                                                    <div><span class="badge bg-primary rounded-pill me-1">B</span> <?php echo htmlspecialchars($t['buyer_name']); ?></div>
                                                    <div><span class="badge bg-warning text-dark rounded-pill me-1">S</span> <?php echo htmlspecialchars($t['seller_name']); ?></div>
                                                </div>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="task_detail.php?id=<?php echo $t['id']; ?>" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                                                    Lanjutkan Tugas <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Available Tasks -->
            <h5 class="fw-bold mb-3 px-2">Tugas Tersedia</h5>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <?php if(count($available_tasks) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3">Waktu Pertemuan</th>
                                        <th>Kendaraan</th>
                                        <th>Pembeli & Penjual</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($available_tasks as $b): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark"><?php echo date('d M Y', strtotime($b['booking_date'])); ?></div>
                                                <div class="small text-danger fw-bold">
                                                    <i class="bi bi-clock me-1"></i> <?php echo date('H:i', strtotime($b['booking_time'])); ?> WIB
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($b['brand'] . ' ' . $b['model']); ?></div>
                                                <div class="small text-muted"><?php echo $b['year']; ?></div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column small">
                                                    <div class="mb-1">
                                                        <span class="badge bg-primary bg-opacity-10 text-primary me-1">Buyer</span>
                                                        <?php echo htmlspecialchars($b['buyer_name']); ?>
                                                        <a href="https://wa.me/<?php echo $b['buyer_phone']; ?>" target="_blank" class="text-success ms-1"><i class="bi bi-whatsapp"></i></a>
                                                    </div>
                                                    <div>
                                                        <span class="badge bg-warning bg-opacity-10 text-dark me-1">Seller</span>
                                                        <?php echo htmlspecialchars($b['seller_name']); ?>
                                                        <a href="https://wa.me/<?php echo $b['seller_phone']; ?>" target="_blank" class="text-success ms-1"><i class="bi bi-whatsapp"></i></a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Tersedia</span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <form method="POST" action="" style="display: inline;">
                                                    <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                                    <button type="submit" name="take_task" value="1" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm">
                                                        <i class="bi bi-geo-alt-fill me-1"></i> Ambil Tugas
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-calendar-x display-4 text-muted opacity-25"></i>
                            </div>
                            <h5 class="fw-bold text-muted">Belum ada tugas baru</h5>
                            <p class="text-muted small">Saat ini belum ada permintaan pendampingan yang tersedia.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
