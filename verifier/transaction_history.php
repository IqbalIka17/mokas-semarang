<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'verifier') {
    header("Location: ../login.php");
    exit;
}

// Search Logic
$search_keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$search_sql = "";
$params = [$_SESSION['user_id']];

if (!empty($search_keyword)) {
    $search_sql = "AND (c.brand LIKE ? OR c.model LIKE ? OR buyer.username LIKE ? OR seller.username LIKE ?)";
    $params[] = "%$search_keyword%";
    $params[] = "%$search_keyword%";
    $params[] = "%$search_keyword%";
    $params[] = "%$search_keyword%";
}

// Fetch Transaction History for Current Verifier
$stmt = $pdo->prepare("
    SELECT b.*, 
           c.brand, c.model, c.year, c.price,
           buyer.username as buyer_name, buyer.phone as buyer_phone,
           seller.username as seller_name, seller.phone as seller_phone
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    JOIN users buyer ON b.user_id = buyer.id
    JOIN users seller ON c.user_id = seller.id
    WHERE b.verifier_id = ? AND b.status IN ('completed', 'cancelled') $search_sql
    ORDER BY b.created_at DESC
");
$stmt->execute($params);
$transactions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Verifier MOKAS</title>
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
                    <h2 class="fw-bold mb-0">Riwayat Transaksi</h2>
                    <p class="text-muted mb-0">Daftar transaksi yang telah Anda tangani.</p>
                </div>
                <div class="d-flex gap-2">
                    <form method="GET" class="d-flex">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="q" class="form-control border-start-0 rounded-end-pill" placeholder="Cari transaksi..." value="<?php echo htmlspecialchars($search_keyword); ?>">
                        </div>
                    </form>
                    <div class="bg-white p-2 px-3 rounded-pill shadow-sm border d-flex align-items-center">
                        <span class="text-muted small fw-bold">Total:</span>
                        <span class="text-danger fw-bold ms-1"><?php echo count($transactions); ?></span>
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
                                        <th class="ps-4 py-3">Tanggal Selesai</th>
                                        <th>Kendaraan</th>
                                        <th>Pembeli & Penjual</th>
                                        <th>Nilai Transaksi</th>
                                        <th>Status Akhir</th>
                                        <th class="text-end pe-4">Catatan</th>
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
                                                <div class="d-flex flex-column gap-1 small">
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-circle p-1 me-2" style="width: 20px; height: 20px; display: flex; justify-content: center; align-items: center;">B</span>
                                                        <span class="fw-medium"><?php echo htmlspecialchars($t['buyer_name']); ?></span>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge bg-warning bg-opacity-10 text-dark border border-warning rounded-circle p-1 me-2" style="width: 20px; height: 20px; display: flex; justify-content: center; align-items: center;">S</span>
                                                        <span class="fw-medium"><?php echo htmlspecialchars($t['seller_name']); ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-dark">Rp <?php echo number_format($t['price'], 0, ',', '.'); ?></span>
                                            </td>
                                            <td>
                                                <?php if($t['status'] == 'completed'): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                                                        <i class="bi bi-check-circle-fill me-1"></i> Berhasil
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3 py-2">
                                                        <i class="bi bi-x-circle-fill me-1"></i> Batal
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end pe-4">
                                                <button class="btn btn-sm btn-light border rounded-pill px-3 text-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#note-<?php echo $t['id']; ?>">
                                                    <i class="bi bi-journal-text me-1"></i> Lihat Catatan
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="collapse bg-light" id="note-<?php echo $t['id']; ?>">
                                            <td colspan="6" class="px-4 py-3">
                                                <small class="text-muted fw-bold d-block mb-1">Catatan Verifier:</small>
                                                <p class="mb-0 small text-dark fst-italic">
                                                    <?php 
                                                        // Extract verifier notes from message column if needed
                                                        // Assuming message stores "User msg [Verifier Notes: ...]"
                                                        preg_match('/\[Verifier Notes: (.*?)\]/', $t['message'], $matches);
                                                        echo $matches[1] ?? 'Tidak ada catatan khusus.';
                                                    ?>
                                                </p>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-clock-history display-4 text-muted opacity-25"></i>
                            </div>
                            <h5 class="fw-bold text-muted">Belum ada riwayat</h5>
                            <p class="text-muted small">Anda belum menyelesaikan transaksi apapun.</p>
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
