<?php
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

    // Handle Profile Update
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $new_password = $_POST['password']; // Optional
        
        $sql = "UPDATE users SET username = ?, email = ?, phone = ?, address = ?";
        $params = [$username, $email, $phone, $address];

        if (!empty($new_password)) {
            $sql .= ", password = ?";
            $params[] = $new_password; // In real app, use password_hash()
        }

        $sql .= " WHERE id = ?";
        $params[] = $user_id;

        $stmt_update = $pdo->prepare($sql);
        if ($stmt_update->execute($params)) {
            // Refresh user data
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            $success_msg = "Profil berhasil diperbarui!";
        } else {
            $error_msg = "Gagal memperbarui profil.";
        }
    }

// Fetch Active Subscription
$stmt_sub = $pdo->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND status = 'active' AND end_date >= NOW() ORDER BY end_date DESC LIMIT 1");
$stmt_sub->execute([$user_id]);
$subscription = $stmt_sub->fetch();

// Fetch My Cars (if seller)
$my_cars = [];
$stats = [
    'total' => 0,
    'verified' => 0,
    'pending' => 0,
    'rejected' => 0
];

if ($user['role'] == 'seller' || $user['role'] == 'dealer') {
    $stmt_cars = $pdo->prepare("
        SELECT c.*, ci.image_path 
        FROM cars c 
        LEFT JOIN car_images ci ON c.id = ci.car_id AND ci.is_primary = 1 
        WHERE c.user_id = ? 
        GROUP BY c.id
        ORDER BY c.created_at DESC
    ");
    $stmt_cars->execute([$user_id]);
    $my_cars = $stmt_cars->fetchAll();

    foreach ($my_cars as $car) {
        $stats['total']++;
        if (isset($stats[$car['status']])) {
            $stats[$car['status']]++;
        }
    }
}

// Handle Delete Car
if (isset($_POST['delete_car']) && isset($_POST['car_id'])) {
    $car_id = $_POST['car_id'];
    
    // Verify ownership
    $check = $pdo->prepare("SELECT id FROM cars WHERE id = ? AND user_id = ?");
    $check->execute([$car_id, $user_id]);
    
    if ($check->fetch()) {
        // Check active bookings
        $active_booking = $pdo->prepare("SELECT id FROM bookings WHERE car_id = ? AND status = 'confirmed'");
        $active_booking->execute([$car_id]);
        
        if ($active_booking->rowCount() > 0) {
            $error_msg = "Gagal menghapus! Mobil ini memiliki booking yang sedang berjalan. Batalkan booking terlebih dahulu.";
        } else {
            // Delete related data first (optional if cascade is set, but safer to do manually)
            $pdo->prepare("DELETE FROM car_images WHERE car_id = ?")->execute([$car_id]);
            $pdo->prepare("DELETE FROM bookings WHERE car_id = ?")->execute([$car_id]);
            $pdo->prepare("DELETE FROM inspections WHERE car_id = ?")->execute([$car_id]);
            
            // Delete car
            $del = $pdo->prepare("DELETE FROM cars WHERE id = ?");
            $del->execute([$car_id]);
            
            header("Location: profile.php");
            exit;
        }
    }
}

// Fetch My Bookings (if buyer)
$my_bookings = [];
if ($user['role'] == 'buyer') {
    $stmt_bookings = $pdo->prepare("
        SELECT b.*, c.brand, c.model, c.year, c.price, ci.image_path, s.username as seller_name
        FROM bookings b
        JOIN cars c ON b.car_id = c.id
        JOIN users s ON c.user_id = s.id
        LEFT JOIN car_images ci ON c.id = ci.car_id AND ci.is_primary = 1
        WHERE b.user_id = ?
        GROUP BY b.id
        ORDER BY b.created_at DESC
    ");
    $stmt_bookings->execute([$user_id]);
    $my_bookings = $stmt_bookings->fetchAll();
}
?>

<div class="container mt-5 mb-5">
    <div class="row g-4">
        <!-- Profile Sidebar -->
        <div class="col-lg-4">
            <?php if(isset($success_msg)): ?>
                <div class="alert alert-success rounded-4 mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>
            
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-dark text-white p-4 text-center border-0">
                    <div class="bg-white text-dark rounded-circle d-flex justify-content-center align-items-center mx-auto mb-3 shadow border border-4 border-white" style="width: 100px; height: 100px; font-size: 40px;">
                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                    </div>
                    <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['username']); ?></h4>
                    <p class="text-white-50 mb-2 small"><?php echo htmlspecialchars($user['email']); ?></p>
                    <span class="badge bg-danger rounded-pill px-3"><?php echo ucfirst($user['role']); ?></span>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light p-2 rounded-circle me-3 text-danger">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Telepon</small>
                            <span class="fw-bold text-dark"><?php echo htmlspecialchars($user['phone']); ?></span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-light p-2 rounded-circle me-3 text-danger">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Alamat</small>
                            <span class="fw-bold text-dark"><?php echo htmlspecialchars($user['address']); ?></span>
                        </div>
                    </div>
                    
                    <button class="btn btn-outline-dark w-100 rounded-pill fw-bold py-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="bi bi-pencil-square me-2"></i> Edit Profil
                    </button>
                </div>
            </div>

            <!-- Edit Profile Modal -->
            <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold">Edit Profil Saya</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                                    <input type="text" name="username" class="form-control rounded-pill" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Email</label>
                                    <input type="email" name="email" class="form-control rounded-pill" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Nomor Telepon</label>
                                    <input type="text" name="phone" class="form-control rounded-pill" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Password Baru (Opsional)</label>
                                    <input type="password" name="password" class="form-control rounded-pill" placeholder="Kosongkan jika tidak ingin mengubah">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-muted">Alamat</label>
                                    <textarea name="address" class="form-control rounded-4" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" name="update_profile" class="btn btn-dark rounded-pill fw-bold py-2">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(($user['role'] == 'seller' || $user['role'] == 'dealer') && $subscription): ?>
            <div class="card border-0 shadow-sm rounded-4 bg-gradient text-white" style="background: linear-gradient(45deg, #FFD700, #FDB931);">
                <div class="card-body p-4 position-relative overflow-hidden">
                    <div class="position-absolute top-0 end-0 p-3 opacity-25">
                        <i class="bi bi-trophy-fill display-1"></i>
                    </div>
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-star-fill me-2"></i> Paket Langganan</h5>
                    <div class="d-flex align-items-center mb-2">
                        <h2 class="mb-0 text-dark fw-bold me-2"><?php echo $subscription['package_type']; ?></h2>
                        <?php if($subscription['package_type'] == 'Platinum'): ?>
                            <span class="badge bg-dark text-warning"><i class="bi bi-crown-fill"></i> VIP</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-dark mb-0 fw-medium small">
                        Aktif sampai: <?php echo date('d M Y', strtotime($subscription['end_date'])); ?>
                    </p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8">
            <?php if($user['role'] == 'seller' || $user['role'] == 'dealer'): ?>
                <!-- Stats Overview -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #E8F0FE;">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="bg-primary text-white d-flex justify-content-center align-items-center rounded-circle me-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-car-front-fill fs-3"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0 text-primary"><?php echo $stats['total']; ?></h2>
                                    <span class="text-secondary fw-bold small">Total Mobil</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #E6F4EA;">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="bg-success text-white d-flex justify-content-center align-items-center rounded-circle me-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-check-lg fs-3"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0 text-success"><?php echo $stats['verified']; ?></h2>
                                    <span class="text-secondary fw-bold small">Terverifikasi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #FEF7E0;">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="bg-warning text-dark d-flex justify-content-center align-items-center rounded-circle me-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-hourglass-split fs-3"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0 text-dark"><?php echo $stats['pending']; ?></h2>
                                    <span class="text-secondary fw-bold small">Menunggu</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Manajemen Mobil</h4>
                    <div>
                        <?php if($user['role'] == 'seller' || $user['role'] == 'dealer'): ?>
                            <a href="langganan.php" class="btn btn-warning rounded-pill fw-bold px-4 me-2 text-dark">
                                <i class="bi bi-star-fill me-2"></i> Upgrade Akun
                            </a>
                        <?php endif; ?>
                        <a href="jual.php" class="btn btn-danger rounded-pill fw-bold px-4">
                            <i class="bi bi-plus-lg me-2"></i> Tambah Mobil
                        </a>
                    </div>
                </div>

                <?php if(isset($error_msg)): ?>
                    <div class="alert alert-danger rounded-4 mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>

                <?php if(count($my_cars) > 0): ?>
                    <div class="row g-4">
                        <?php foreach($my_cars as $car): ?>
                            <div class="col-md-6">
                                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-hover">
                                    <div class="position-relative">
                                        <img src="<?php echo $car['image_path'] ? $car['image_path'] : 'https://placehold.co/600x400?text=No+Image'; ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <?php 
                                            $status_badges = [
                                                'verified' => ['bg' => 'bg-success', 'icon' => 'bi-check-circle-fill', 'text' => 'Live'],
                                                'pending' => ['bg' => 'bg-warning text-dark', 'icon' => 'bi-hourglass-split', 'text' => 'Review'],
                                                'rejected' => ['bg' => 'bg-danger', 'icon' => 'bi-x-circle-fill', 'text' => 'Ditolak']
                                            ];
                                            $badge = $status_badges[$car['status']] ?? ['bg' => 'bg-secondary', 'icon' => 'bi-question', 'text' => $car['status']];
                                            ?>
                                            <span class="badge <?php echo $badge['bg']; ?> shadow-sm rounded-pill px-3 py-2">
                                                <i class="bi <?php echo $badge['icon']; ?> me-1"></i> <?php echo $badge['text']; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="card-body p-3">
                                        <h5 class="card-title fw-bold mb-1"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h5>
                                        <p class="text-danger fw-bold mb-2">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></p>
                                        <p class="small text-muted mb-0">
                                            <i class="bi bi-calendar me-1"></i> <?php echo $car['year']; ?> • 
                                            <i class="bi bi-speedometer2 me-1"></i> <?php echo number_format($car['kilometers']); ?> km
                                        </p>
                                    </div>
                                    <div class="card-footer bg-white border-top-0 pt-0 pb-3 px-3">
                                        <div class="d-grid gap-2">
                                            <a href="detail.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-dark btn-sm rounded-pill fw-bold py-2">Lihat Detail</a>
                                            <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus iklan mobil ini? Data yang dihapus tidak dapat dikembalikan.');">
                                                <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                                <button type="submit" name="delete_car" class="btn btn-outline-danger btn-sm rounded-pill fw-bold w-100 py-2">
                                                    <i class="bi bi-trash me-1"></i> Hapus Iklan
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                        <i class="bi bi-car-front text-muted display-1 mb-3"></i>
                        <h5>Belum ada mobil yang dijual</h5>
                        <p class="text-muted mb-4">Mulai jual mobilmu sekarang dan jangkau ribuan pembeli.</p>
                        <a href="jual.php" class="btn btn-danger rounded-pill fw-bold px-4">Mulai Jual Mobil</a>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <!-- Buyer View -->
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center mb-4">
                    <h3 class="fw-bold mb-3">Selamat Datang, <?php echo htmlspecialchars($user['username']); ?>!</h3>
                    <p class="text-muted lead mb-4">Siap menemukan mobil impianmu hari ini? Jelajahi ribuan pilihan mobil berkualitas di MOKAS.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="search.php" class="btn btn-danger btn-lg rounded-pill fw-bold px-5">Cari Mobil</a>
                    </div>
                </div>

                <!-- My Bookings -->
                <h4 class="fw-bold mb-3">Riwayat Booking</h4>
                <?php if(count($my_bookings) > 0): ?>
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-secondary small text-uppercase">
                                        <tr>
                                            <th class="ps-4 py-3">Mobil</th>
                                            <th>Jadwal</th>
                                            <th>Penjual</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($my_bookings as $booking): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?php echo $booking['image_path'] ? $booking['image_path'] : 'https://placehold.co/100x70'; ?>" class="rounded-3 me-3" style="width: 60px; height: 40px; object-fit: cover;">
                                                        <div>
                                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($booking['brand'] . ' ' . $booking['model']); ?></div>
                                                            <small class="text-muted"><?php echo $booking['year']; ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-danger"><?php echo date('d M Y', strtotime($booking['booking_date'])); ?></div>
                                                    <small class="text-muted"><?php echo date('H:i', strtotime($booking['booking_time'])); ?> WIB</small>
                                                </td>
                                                <td>
                                                    <div class="small fw-bold"><?php echo htmlspecialchars($booking['seller_name']); ?></div>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $status_badges = [
                                                            'pending' => ['bg' => 'bg-secondary', 'text' => 'Menunggu'],
                                                            'confirmed' => ['bg' => 'bg-success', 'text' => 'Diterima'],
                                                            'rejected' => ['bg' => 'bg-danger', 'text' => 'Ditolak'],
                                                            'completed' => ['bg' => 'bg-primary', 'text' => 'Selesai'],
                                                            'cancelled' => ['bg' => 'bg-dark', 'text' => 'Batal']
                                                        ];
                                                        $badge = $status_badges[$booking['status']] ?? $status_badges['pending'];
                                                    ?>
                                                    <span class="badge <?php echo $badge['bg']; ?> rounded-pill px-3"><?php echo $badge['text']; ?></span>
                                                </td>
                                                <td>
                                                    <a href="detail.php?id=<?php echo $booking['car_id']; ?>" class="btn btn-sm btn-outline-dark rounded-pill">
                                                        Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-dashed">
                        <i class="bi bi-calendar-x text-muted display-4 mb-3 opacity-25"></i>
                        <h6 class="text-muted">Belum ada riwayat booking</h6>
                        <p class="small text-muted mb-0">Lakukan booking jadwal lihat unit pada mobil yang Anda minati.</p>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.card-hover {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
