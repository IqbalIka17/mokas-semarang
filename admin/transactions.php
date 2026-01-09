<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Search Logic
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "
    SELECT b.*, 
           c.brand, c.model, c.year, c.price,
           buyer.username as buyer_name,
           seller.username as seller_name,
           verifier.username as verifier_name
    FROM bookings b
    LEFT JOIN cars c ON b.car_id = c.id
    LEFT JOIN users buyer ON b.user_id = buyer.id
    LEFT JOIN users seller ON c.user_id = seller.id
    LEFT JOIN users verifier ON b.verifier_id = verifier.id
    WHERE b.status IN ('confirmed', 'completed', 'cancelled')
";

$params = [];
if (!empty($search)) {
    $sql .= " AND (buyer.username LIKE ? OR seller.username LIKE ? OR c.brand LIKE ? OR c.model LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

$sql .= " ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

// Calculate Total Commission
$total_commission = 0;
foreach ($transactions as $t) {
    if ($t['status'] == 'completed') {
        $total_commission += $t['commission'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - Admin MOKAS</title>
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
                    <h2 class="fw-bold mb-0">Laporan Transaksi</h2>
                    <p class="text-muted mb-0">Memantau riwayat jual-beli dan pendapatan komisi.</p>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <form class="d-flex" method="GET">
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="q" class="form-control border-start-0 rounded-end-pill" placeholder="Cari transaksi..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </form>
                    <div class="bg-white p-2 px-3 rounded-4 shadow-sm border d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                            <i class="bi bi-wallet2 fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted fw-bold d-block" style="font-size: 0.7rem;">Total Komisi</small>
                            <h5 class="text-success fw-bold mb-0">Rp <?php echo number_format($total_commission, 0, ',', '.'); ?></h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <?php if(count($transactions) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3">Tanggal</th>
                                        <th>Kendaraan</th>
                                        <th>Pembeli & Penjual</th>
                                        <th>Harga Deal</th>
                                        <th>Komisi</th>
                                        <th>Status</th>
                                        <th>Verifier</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($transactions as $t): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark"><?php echo date('d M Y', strtotime($t['created_at'])); ?></div>
                                                <div class="small text-muted"><?php echo date('H:i', strtotime($t['created_at'])); ?> WIB</div>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($t['brand'] . ' ' . $t['model']); ?></div>
                                                <div class="small text-muted"><?php echo $t['year']; ?></div>
                                            </td>
                                            <td>
                                                <div class="small">
                                                    <div class="mb-1"><i class="bi bi-person-fill text-primary"></i> <?php echo htmlspecialchars($t['buyer_name']); ?></div>
                                                    <div><i class="bi bi-shop text-warning"></i> <?php echo htmlspecialchars($t['seller_name']); ?></div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold">Rp <?php echo number_format($t['price'], 0, ',', '.'); ?></span>
                                            </td>
                                            <td>
                                                <?php if($t['commission'] > 0): ?>
                                                    <span class="text-success fw-bold">+ Rp <?php echo number_format($t['commission'], 0, ',', '.'); ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($t['status'] == 'completed'): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Berhasil</span>
                                                <?php elseif($t['status'] == 'confirmed'): ?>
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3">Proses</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3">Batal</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($t['verifier_name']): ?>
                                                    <span class="badge bg-secondary bg-opacity-10 text-dark border rounded-pill">
                                                        <i class="bi bi-shield-check me-1"></i> <?php echo htmlspecialchars($t['verifier_name']); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted small fst-italic">Tanpa Verifier</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <img src="https://placehold.co/200x150?text=Empty" class="mb-3 opacity-50" alt="Empty">
                            <h5 class="fw-bold text-muted">Belum ada transaksi</h5>
                            <p class="text-muted small">Belum ada transaksi yang tercatat.</p>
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
