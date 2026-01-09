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
    $search_sql = "AND (c.brand LIKE ? OR c.model LIKE ? OR u.username LIKE ?)";
    $params[] = "%$search_keyword%";
    $params[] = "%$search_keyword%";
    $params[] = "%$search_keyword%";
}

// Fetch Inspection History
$stmt = $pdo->prepare("
    SELECT i.*, c.brand, c.model, c.year, u.username as seller_name
    FROM inspections i
    JOIN cars c ON i.car_id = c.id
    JOIN users u ON c.user_id = u.id
    WHERE i.verifier_id = ? $search_sql
    ORDER BY i.inspection_date DESC
");
$stmt->execute($params);
$history = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Inspeksi - Verifier MOKAS</title>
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
                    <h2 class="fw-bold mb-0">Riwayat Inspeksi</h2>
                    <p class="text-muted mb-0">Daftar kendaraan yang telah Anda periksa.</p>
                </div>
                <div class="d-flex gap-2">
                    <form method="GET" class="d-flex">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="q" class="form-control border-start-0 rounded-end-pill" placeholder="Cari mobil..." value="<?php echo htmlspecialchars($search_keyword); ?>">
                        </div>
                    </form>
                    <div class="bg-white p-2 px-3 rounded-pill shadow-sm border d-flex align-items-center">
                        <span class="text-muted small fw-bold">Total:</span>
                        <span class="text-danger fw-bold ms-1"><?php echo count($history); ?></span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <?php if(count($history) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3">Kendaraan</th>
                                        <th>Penjual</th>
                                        <th>Tanggal Inspeksi</th>
                                        <th>Hasil</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($history as $item): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($item['brand'] . ' ' . $item['model']); ?></div>
                                                <div class="small text-muted"><?php echo $item['year']; ?></div>
                                            </td>
                                            <td>
                                                <i class="bi bi-person-circle me-1 text-muted"></i> <?php echo htmlspecialchars($item['seller_name']); ?>
                                            </td>
                                            <td>
                                                <div class="small text-dark fw-bold"><?php echo date('d M Y', strtotime($item['inspection_date'])); ?></div>
                                                <div class="small text-muted" style="font-size: 11px;"><?php echo date('H:i', strtotime($item['inspection_date'])); ?> WIB</div>
                                            </td>
                                            <td>
                                                <?php if($item['result'] == 'pass'): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">
                                                        <i class="bi bi-check-circle-fill me-1"></i> LULUS
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3">
                                                        <i class="bi bi-x-circle-fill me-1"></i> DITOLAK
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="history_detail.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Detail</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <img src="https://placehold.co/200x150?text=Empty" class="mb-3 opacity-50" alt="Empty">
                            <h5 class="fw-bold text-muted">Belum ada riwayat</h5>
                            <p class="text-muted small">Anda belum melakukan inspeksi apapun.</p>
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
