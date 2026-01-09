<?php
require_once 'config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'seller' && $_SESSION['role'] != 'dealer')) {
    header("Location: login.php");
    exit;
}

// Handle Status Update
if (isset($_POST['action']) && isset($_POST['booking_id'])) {
    $status = $_POST['action'] == 'accept' ? 'confirmed' : 'rejected';
    $booking_id = $_POST['booking_id'];
    
    // Verify ownership
    $check = $pdo->prepare("
        SELECT b.id FROM bookings b 
        JOIN cars c ON b.car_id = c.id 
        WHERE b.id = ? AND c.user_id = ?
    ");
    $check->execute([$booking_id, $_SESSION['user_id']]);
    
    if ($check->fetch()) {
        $update = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $update->execute([$status, $booking_id]);
        $success_msg = "Status booking berhasil diperbarui.";
    }
}

// Fetch Incoming Bookings
$stmt = $pdo->prepare("
    SELECT b.*, c.brand, c.model, c.year, u.username as buyer_name, u.phone as buyer_phone
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    JOIN users u ON b.user_id = u.id
    WHERE c.user_id = ?
    GROUP BY b.id
    ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-4 mb-5">
    <div class="row">
        <div class="col-md-3">
            <!-- Sidebar Menu for Seller (Simple) -->
            <div class="list-group shadow-sm rounded-4 border-0 mb-4">
                <a href="profile.php" class="list-group-item list-group-item-action border-0 py-3 px-4">
                    <i class="bi bi-person-circle me-2"></i> Profil & Iklan
                </a>
                <a href="seller_bookings.php" class="list-group-item list-group-item-action border-0 py-3 px-4 active bg-danger text-white fw-bold">
                    <i class="bi bi-calendar-check me-2"></i> Permintaan Booking
                    <?php if(count($bookings) > 0): ?>
                        <span class="badge bg-white text-danger rounded-pill float-end"><?php echo count($bookings); ?></span>
                    <?php endif; ?>
                </a>
                <a href="jual.php" class="list-group-item list-group-item-action border-0 py-3 px-4">
                    <i class="bi bi-plus-circle me-2"></i> Pasang Iklan Baru
                </a>
            </div>
        </div>
        
        <div class="col-md-9">
            <h3 class="fw-bold mb-4">Permintaan Lihat Unit</h3>

            <?php if(isset($success_msg)): ?>
                <div class="alert alert-success rounded-4 mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <?php if(count($bookings) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 py-3">Pembeli</th>
                                        <th>Mobil</th>
                                        <th>Jadwal</th>
                                        <th>Pesan</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($bookings as $b): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 32px; height: 32px;">
                                                        <?php echo strtoupper(substr($b['buyer_name'], 0, 1)); ?>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark lh-1"><?php echo htmlspecialchars($b['buyer_name']); ?></div>
                                                        <a href="https://wa.me/<?php echo $b['buyer_phone']; ?>" target="_blank" class="small text-success text-decoration-none fw-medium" style="font-size: 0.8rem;">
                                                            <i class="bi bi-whatsapp me-1"></i> Hubungi
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="small text-muted"><?php echo $b['year']; ?></div>
                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($b['brand'] . ' ' . $b['model']); ?></div>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-danger"><?php echo date('d M Y', strtotime($b['booking_date'])); ?></div>
                                                <div class="small text-muted"><?php echo date('H:i', strtotime($b['booking_time'])); ?> WIB</div>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" data-bs-toggle="modal" data-bs-target="#msgModal<?php echo $b['id']; ?>">
                                                    <i class="bi bi-chat-text me-1"></i> Lihat Pesan
                                                </button>

                                                <!-- Message Modal -->
                                                <div class="modal fade" id="msgModal<?php echo $b['id']; ?>" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content rounded-4 border-0">
                                                            <div class="modal-header border-0 pb-0">
                                                                <h6 class="modal-title fw-bold">Pesan dari Pembeli</h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body pt-3 pb-4">
                                                                <div class="bg-light p-3 rounded-3 text-start text-dark">
                                                                    <?php 
                                                                        $clean_message = preg_replace('/\[Verifier Notes:.*?\]/', '', $b['message'] ?? '');
                                                                        echo nl2br(htmlspecialchars(trim($clean_message) ?: 'Tidak ada pesan tambahan.')); 
                                                                    ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php 
                                                    $status_class = 'bg-secondary';
                                                    $status_text = 'Menunggu';
                                                    
                                                    if($b['status'] == 'confirmed') { 
                                                        $status_class = 'bg-success'; 
                                                        $status_text = 'Diterima'; 
                                                    } elseif($b['status'] == 'rejected') { 
                                                        $status_class = 'bg-danger'; 
                                                        $status_text = 'Ditolak'; 
                                                    } elseif($b['status'] == 'completed') { 
                                                        $status_class = 'bg-primary'; 
                                                        $status_text = 'Selesai'; 
                                                    } elseif($b['status'] == 'cancelled') { 
                                                        $status_class = 'bg-dark'; 
                                                        $status_text = 'Dibatalkan'; 
                                                    }
                                                ?>
                                                <span class="badge <?php echo $status_class; ?> rounded-pill"><?php echo $status_text; ?></span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <?php if($b['status'] == 'pending'): ?>
                                                    <div class="d-flex justify-content-end gap-2">
                                                        <form method="POST" class="d-flex gap-2">
                                                            <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                                            <button type="submit" name="action" value="accept" class="btn btn-sm btn-success rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Terima Booking">
                                                                <i class="bi bi-check-lg fs-5"></i>
                                                            </button>
                                                            <button type="submit" name="action" value="reject" class="btn btn-sm btn-outline-danger rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Tolak Booking">
                                                                <i class="bi bi-x-lg fs-6"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                <?php elseif($b['status'] == 'completed'): ?>
                                                    <span class="text-primary fw-bold small">
                                                        <i class="bi bi-check-circle-fill me-1"></i> Transaksi Berhasil
                                                    </span>
                                                <?php elseif($b['status'] == 'cancelled'): ?>
                                                    <span class="text-secondary fw-bold small">
                                                        <i class="bi bi-x-circle-fill me-1"></i> Dibatalkan
                                                    </span>
                                                <?php elseif($b['status'] == 'rejected'): ?>
                                                    <span class="text-danger fw-bold small">
                                                        <i class="bi bi-x-circle-fill me-1"></i> Ditolak
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-warning fw-bold small">
                                                        <i class="bi bi-hourglass-split me-1"></i> Menunggu Verifier
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <img src="https://placehold.co/200x150?text=Empty" class="mb-3 opacity-50 rounded-3" alt="Empty">
                            <h5 class="fw-bold text-muted">Belum ada permintaan</h5>
                            <p class="text-muted small">Iklan Anda belum mendapatkan permintaan booking.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
