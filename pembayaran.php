<?php
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['plan'])) {
    header("Location: langganan.php");
    exit;
}

$plan_code = strtolower($_GET['plan']);
$plan_name = ucfirst($plan_code);
$prices = [
    'silver' => 150000,
    'gold' => 300000,
    'platinum' => 500000
];

if (!array_key_exists($plan_code, $prices)) {
    header("Location: langganan.php");
    exit;
}

$price = $prices[$plan_code];

// Handle Payment Process
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $duration_days = 30;
    
    // Calculate start and end dates
    $start_date = date('Y-m-d H:i:s');
    $end_date = date('Y-m-d H:i:s', strtotime("+$duration_days days"));
    
    // Check if user already has a subscription
    $stmt_check = $pdo->prepare("SELECT id FROM subscriptions WHERE user_id = ? AND status = 'active'");
    $stmt_check->execute([$user_id]);
    $existing_sub = $stmt_check->fetch();
    
    if ($existing_sub) {
        // Update existing subscription
        $stmt = $pdo->prepare("UPDATE subscriptions SET package_type = ?, start_date = ?, end_date = ?, status = 'active' WHERE user_id = ?");
        $success = $stmt->execute([$plan_name, $start_date, $end_date, $user_id]);
    } else {
        // Insert new subscription
        $stmt = $pdo->prepare("INSERT INTO subscriptions (user_id, package_type, start_date, end_date, status) VALUES (?, ?, ?, ?, 'active')");
        $success = $stmt->execute([$user_id, $plan_name, $start_date, $end_date]);
    }
    
    if ($success) {
        // Show success message and redirect
        echo "<script>
            alert('Pembayaran Berhasil! Paket $plan_name telah aktif.');
            window.location.href = 'index.php';
        </script>";
        exit;
    } else {
        $error = "Terjadi kesalahan saat memproses pembayaran.";
    }
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-dark text-white p-4 rounded-top-4 text-center">
                    <h5 class="mb-0 text-white-50">Konfirmasi Pembayaran</h5>
                    <h2 class="fw-bold mt-2">Paket <?php echo $plan_name; ?></h2>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <span class="display-4 fw-bold text-danger">Rp <?php echo number_format($price, 0, ',', '.'); ?></span>
                        <span class="text-muted">/ bulan</span>
                    </div>

                    <div class="alert alert-info border-0 d-flex align-items-center mb-4">
                        <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                        <small>Langganan ini akan membuka fitur rekomendasi dan menambah slot iklan mobil Anda.</small>
                    </div>

                    <form method="POST" action="">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Metode Pembayaran</label>
                            
                            <div class="list-group">
                                <label class="list-group-item list-group-item-action d-flex align-items-center p-3">
                                    <input class="form-check-input me-3" type="radio" name="payment_method" value="bca" checked>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">Transfer Bank BCA</h6>
                                        <small class="text-muted">Virtual Account</small>
                                    </div>
                                    <i class="bi bi-bank fs-4 text-primary"></i>
                                </label>
                                <label class="list-group-item list-group-item-action d-flex align-items-center p-3">
                                    <input class="form-check-input me-3" type="radio" name="payment_method" value="mandiri">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">Transfer Bank Mandiri</h6>
                                        <small class="text-muted">Virtual Account</small>
                                    </div>
                                    <i class="bi bi-bank2 fs-4 text-warning"></i>
                                </label>
                                <label class="list-group-item list-group-item-action d-flex align-items-center p-3">
                                    <input class="form-check-input me-3" type="radio" name="payment_method" value="gopay">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">GoPay / QRIS</h6>
                                        <small class="text-muted">Scan QR Code</small>
                                    </div>
                                    <i class="bi bi-qr-code-scan fs-4 text-success"></i>
                                </label>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill fw-bold py-3">
                                <i class="bi bi-shield-lock-fill me-2"></i> Bayar Sekarang
                            </button>
                        </div>
                        <div class="text-center mt-3">
                            <a href="langganan.php" class="text-muted text-decoration-none small">Batalkan & Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
