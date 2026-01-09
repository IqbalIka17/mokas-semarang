<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'verifier') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: transactions.php");
    exit;
}

$booking_id = $_GET['id'];

// Fetch Booking Details
$stmt = $pdo->prepare("
    SELECT b.*, 
           c.id as car_id, c.brand, c.model, c.year, c.price,
           buyer.username as buyer_name, buyer.phone as buyer_phone,
           seller.username as seller_name, seller.phone as seller_phone, seller.address as seller_address
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    JOIN users buyer ON b.user_id = buyer.id
    JOIN users seller ON c.user_id = seller.id
    WHERE b.id = ? AND b.verifier_id = ?
");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$task = $stmt->fetch();

if (!$task) {
    echo "Tugas tidak ditemukan atau bukan milik Anda.";
    exit;
}

// Handle Transaction Status Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['transaction_status'])) {
    $status = $_POST['transaction_status']; // 'completed' or 'cancelled'
    $notes = $_POST['notes'] ?? '';
    $commission = 0;

    if ($status == 'completed') {
        // Calculate Commission based on price tiers
        $price = $task['price'];
        if ($price <= 100000000) {
            $commission = 750000;
        } elseif ($price <= 200000000) {
            $commission = 1000000;
        } elseif ($price <= 500000000) {
            $commission = 1250000;
        } elseif ($price <= 1000000000) {
            $commission = 1500000;
        } else {
            $commission = 2000000;
        }
        
        // Update car status to sold
        $update_car = $pdo->prepare("UPDATE cars SET status = 'sold' WHERE id = ?");
        $update_car->execute([$task['car_id']]);
    }
    
    // Update booking status and commission
    $update_booking = $pdo->prepare("UPDATE bookings SET status = ?, commission = ?, message = CONCAT(message, ' [Verifier Notes: ', ?, ']') WHERE id = ?");
    $update_booking->execute([$status == 'completed' ? 'completed' : 'cancelled', $commission, $notes, $booking_id]);
    
    // Redirect to history directly
    echo "<script>alert('Laporan transaksi berhasil disimpan. Tugas selesai.'); window.location.href='transaction_history.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tugas - Verifier MOKAS</title>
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
            <a href="transactions.php" class="text-decoration-none text-muted mb-3 d-inline-block fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal
            </a>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Detail Penugasan</h2>
                    <span class="badge bg-warning text-dark mt-2 border border-warning rounded-pill px-3">
                        <i class="bi bi-hourglass-split me-1"></i> Sedang Berlangsung
                    </span>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#failModal">
                        <i class="bi bi-x-circle me-2"></i> Transaksi Gagal
                    </button>
                    <button class="btn btn-success rounded-pill fw-bold px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#successModal">
                        <i class="bi bi-check-circle me-2"></i> Transaksi Berhasil
                    </button>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column: Meeting Info -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="fw-bold mb-0"><i class="bi bi-calendar-event me-2 text-primary"></i>Jadwal & Lokasi</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="small text-muted fw-bold">Tanggal</label>
                                    <div class="fs-5 fw-bold text-dark"><?php echo date('l, d F Y', strtotime($task['booking_date'])); ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted fw-bold">Jam</label>
                                    <div class="fs-5 fw-bold text-danger"><?php echo date('H:i', strtotime($task['booking_time'])); ?> WIB</div>
                                </div>
                            </div>
                            
                            <div class="bg-light p-3 rounded-3 border">
                                <label class="small text-muted fw-bold d-block mb-1">Lokasi Pertemuan (Alamat Penjual)</label>
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-geo-alt-fill text-danger me-2 mt-1"></i>
                                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($task['seller_address']); ?></span>
                                </div>
                                <div class="mt-3">
                                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($task['seller_address']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                                        <i class="bi bi-map me-1"></i> Buka di Google Maps
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Car Info -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="fw-bold mb-0"><i class="bi bi-car-front-fill me-2 text-danger"></i>Informasi Kendaraan</h5>
                        </div>
                        <div class="card-body p-4">
                            <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($task['brand'] . ' ' . $task['model']); ?></h3>
                            <div class="mb-3 text-muted"><?php echo $task['year']; ?></div>
                            <h4 class="text-danger fw-bold">Rp <?php echo number_format($task['price'], 0, ',', '.'); ?></h4>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Contact Info -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="fw-bold mb-0">Kontak Pihak Terkait</h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Buyer -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">Pembeli</span>
                                </div>
                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($task['buyer_name']); ?></h6>
                                <a href="https://wa.me/<?php echo $task['buyer_phone']; ?>" target="_blank" class="btn btn-success btn-sm w-100 rounded-pill mt-2">
                                    <i class="bi bi-whatsapp me-2"></i> Hubungi Pembeli
                                </a>
                            </div>
                            
                            <hr class="border-secondary border-opacity-10">

                            <!-- Seller -->
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-warning bg-opacity-10 text-dark rounded-pill">Penjual</span>
                                </div>
                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($task['seller_name']); ?></h6>
                                <a href="https://wa.me/<?php echo $task['seller_phone']; ?>" target="_blank" class="btn btn-success btn-sm w-100 rounded-pill mt-2">
                                    <i class="bi bi-whatsapp me-2"></i> Hubungi Penjual
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 bg-info bg-opacity-10">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-info-emphasis"><i class="bi bi-info-circle-fill me-2"></i>Panduan Verifier</h6>
                            <ul class="small text-muted ps-3 mb-0 mt-2">
                                <li>Pastikan datang 15 menit lebih awal.</li>
                                <li>Bawa peralatan inspeksi lengkap.</li>
                                <li>Lakukan cek fisik & dokumen secara teliti.</li>
                                <li>Gunakan tombol "Mulai Inspeksi" untuk mengisi laporan.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success display-1"></i>
                </div>
                <h4 class="fw-bold mb-2">Konfirmasi Transaksi Berhasil</h4>
                <p class="text-muted mb-4">Apakah pembeli dan penjual sepakat melakukan transaksi? Mobil akan ditandai sebagai "Terjual".</p>
                <form method="POST">
                    <input type="hidden" name="transaction_status" value="completed">
                    <textarea name="notes" class="form-control mb-3" placeholder="Catatan tambahan (opsional)..."></textarea>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success rounded-pill fw-bold py-2">Ya, Transaksi Selesai</button>
                        <button type="button" class="btn btn-light rounded-pill fw-bold py-2" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Fail Modal -->
<div class="modal fade" id="failModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="bi bi-x-circle-fill text-danger display-1"></i>
                </div>
                <h4 class="fw-bold mb-2">Transaksi Gagal/Batal</h4>
                <p class="text-muted mb-4">Mengapa transaksi tidak terjadi? Silakan berikan alasan.</p>
                <form method="POST">
                    <input type="hidden" name="transaction_status" value="cancelled">
                    <textarea name="notes" class="form-control mb-3" required placeholder="Alasan pembatalan (cth: Pembeli tidak cocok harga, kondisi tidak sesuai, dll)..."></textarea>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger rounded-pill fw-bold py-2">Konfirmasi Pembatalan</button>
                        <button type="button" class="btn btn-light rounded-pill fw-bold py-2" data-bs-dismiss="modal">Kembali</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
