<?php
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$seller_id = $_GET['id'];

// Fetch Seller Details
$stmt_seller = $pdo->prepare("SELECT username, role, phone, address, created_at FROM users WHERE id = ?");
$stmt_seller->execute([$seller_id]);
$seller = $stmt_seller->fetch();

if (!$seller) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Penjual tidak ditemukan.</div></div>";
    include 'includes/footer.php';
    exit;
}

// Fetch Seller's Verified Cars
$stmt_cars = $pdo->prepare("
    SELECT c.*, ci.image_path 
    FROM cars c 
    LEFT JOIN car_images ci ON c.id = ci.car_id AND ci.is_primary = 1 
    WHERE c.user_id = ? AND c.status = 'verified'
    ORDER BY c.created_at DESC
");
$stmt_cars->execute([$seller_id]);
$seller_cars = $stmt_cars->fetchAll();
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <!-- Seller Profile Sidebar -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden sticky-top" style="top: 100px; z-index: 1;">
                <div class="card-body p-4 text-center">
                    <div class="bg-dark rounded-circle text-white d-flex justify-content-center align-items-center mx-auto mb-3 shadow" style="width: 100px; height: 100px; font-size: 40px;">
                        <?php echo strtoupper(substr($seller['username'], 0, 1)); ?>
                    </div>
                    <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($seller['username']); ?></h3>
                    <span class="badge bg-secondary rounded-pill mb-3 px-3 py-2"><?php echo ucfirst($seller['role']); ?></span>
                    
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i> Bergabung <?php echo date('M Y', strtotime($seller['created_at'])); ?></span>
                        <span class="text-muted small">•</span>
                        <span class="text-muted small"><i class="bi bi-car-front-fill me-1"></i> <?php echo count($seller_cars); ?> Mobil Terjual</span>
                    </div>

                    <hr class="opacity-10 my-4">

                    <div class="text-start mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-light p-2 rounded-circle me-3">
                                <i class="bi bi-geo-alt-fill text-danger fs-5"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block fw-bold">Lokasi</small>
                                <span class="text-dark"><?php echo htmlspecialchars($seller['address']); ?></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="bg-light p-2 rounded-circle me-3">
                                <i class="bi bi-telephone-fill text-success fs-5"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block fw-bold">Kontak</small>
                                <span class="text-dark"><?php echo htmlspecialchars($seller['phone']); ?></span>
                            </div>
                        </div>
                    </div>

                    <a href="https://wa.me/<?php echo $seller['phone']; ?>" target="_blank" class="btn btn-success w-100 rounded-pill fw-bold py-2">
                        <i class="bi bi-whatsapp me-2"></i> Chat Penjual
                    </a>
                </div>
            </div>
        </div>

        <!-- Seller's Listings -->
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Daftar Mobil Dijual</h4>
                <div class="text-muted small"><?php echo count($seller_cars); ?> unit tersedia</div>
            </div>

            <?php if(count($seller_cars) > 0): ?>
                <div class="row g-4">
                    <?php foreach($seller_cars as $car): ?>
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-car">
                                <div class="position-relative">
                                    <?php if (isset($car['package_type']) && $car['package_type'] == 'Platinum'): ?>
                                        <div class="position-absolute top-0 start-0 m-2 d-flex gap-1 flex-wrap" style="z-index: 2;">
                                            <span class="badge bg-warning text-dark d-flex align-items-center gap-1 shadow-sm rounded-pill px-2" style="font-size: 0.65rem;">
                                                <i class="bi bi-crown-fill"></i> SUPER DEALER
                                            </span>
                                            <span class="badge bg-warning text-dark d-flex align-items-center gap-1 shadow-sm rounded-pill px-2" style="font-size: 0.65rem;">
                                                <i class="bi bi-lightning-fill"></i> HIGHLIGHT
                                            </span>
                                        </div>
                                    <?php elseif (isset($car['package_type']) && $car['package_type'] == 'Gold'): ?>
                                        <div class="position-absolute top-0 start-0 m-2" style="z-index: 2;">
                                            <span class="badge bg-warning text-dark d-flex align-items-center gap-1 shadow-sm rounded-pill px-2" style="font-size: 0.65rem;">
                                                <i class="bi bi-lightning-fill"></i> HIGHLIGHT
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    <img src="<?php echo $car['image_path'] ?? 'https://placehold.co/600x400?text=No+Image'; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($car['brand']); ?>" style="height: 200px; object-fit: cover;">
                                    <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm px-3 py-2 rounded-pill fw-bold">
                                        <?php echo $car['year']; ?>
                                    </span>
                                </div>
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-bold mb-1"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h5>
                                    <p class="text-muted small mb-3"><?php echo $car['transmission']; ?> • <?php echo number_format($car['kilometers']); ?> km</p>
                                    <h5 class="text-danger fw-bold mb-0">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></h5>
                                </div>
                                <div class="card-footer bg-white border-top-0 p-4 pt-0">
                                    <a href="detail.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-dark w-100 rounded-pill fw-bold">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5 bg-light rounded-4">
                    <i class="bi bi-car-front text-muted display-1 mb-3"></i>
                    <h5 class="text-muted">Belum ada mobil yang dijual saat ini.</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.card-car {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card-car:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
