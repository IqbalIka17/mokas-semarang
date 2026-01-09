<?php
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch Recommended Cars (Subscribed Sellers - Gold/Platinum)
    try {
        $stmt_rec = $pdo->query("
            SELECT c.*, ci.image_path, u.username, s.package_type
            FROM cars c 
            JOIN users u ON c.user_id = u.id 
            JOIN subscriptions s ON u.id = s.user_id
            LEFT JOIN car_images ci ON c.id = ci.car_id AND ci.is_primary = 1 
            WHERE c.status = 'verified' 
            AND s.status = 'active'
            AND s.end_date >= NOW()
            GROUP BY c.id
            ORDER BY RAND() LIMIT 4
        ");
        $recommended_cars = $stmt_rec->fetchAll();

    // Fetch New Cars
    $stmt_new = $pdo->query("
        SELECT c.*, ci.image_path, u.username, s.package_type
        FROM cars c 
        JOIN users u ON c.user_id = u.id 
        LEFT JOIN subscriptions s ON u.id = s.user_id AND s.status = 'active' AND s.end_date >= NOW()
        LEFT JOIN car_images ci ON c.id = ci.car_id AND ci.is_primary = 1 
        WHERE c.status = 'verified' 
        GROUP BY c.id
        ORDER BY c.created_at DESC LIMIT 8
    ");
    $new_cars = $stmt_new->fetchAll();
} catch (PDOException $e) {
    // Handle error gracefully if tables don't exist yet or query fails
    $recommended_cars = [];
    $new_cars = [];
}
?>

<!-- Hero Section -->
<section class="hero-section text-center align-items-center d-flex" style="min-height: 80vh;">
    <div class="container position-relative" style="z-index: 2;">
        <h1 class="display-3 fw-bold mb-4">Temukan Mobil Impianmu</h1>
        <p class="lead mb-5 fs-4">Platform Jual Beli Mobil Bekas <span class="text-danger fw-bold">Tanpa Perantara</span>.</p>
        
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <form action="search.php" method="GET">
                    <div class="input-group input-group-lg bg-white rounded-pill p-1 shadow-lg">
                        <span class="input-group-text bg-transparent border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                        <input class="form-control border-0 shadow-none bg-transparent" type="search" name="q" placeholder="Cari merk atau model..." aria-label="Search">
                        <button class="btn btn-danger rounded-pill px-4 fw-bold" type="submit">Cari</button>
                    </div>
                </form>
                <div class="mt-3 text-center small text-light">
                    <span class="me-2 opacity-75">Populer:</span>
                    <a href="search.php?q=Avanza" class="text-white text-decoration-none me-2 border-bottom border-white border-opacity-25">Avanza</a>
                    <a href="search.php?q=Brio" class="text-white text-decoration-none me-2 border-bottom border-white border-opacity-25">Brio</a>
                    <a href="search.php?q=Innova" class="text-white text-decoration-none border-bottom border-white border-opacity-25">Innova</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <div class="p-4 rounded-3 h-100 hover-effect">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-people-fill fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Tanpa Perantara</h5>
                    <p class="text-muted small">Transaksi langsung antara penjual dan pembeli tanpa mark-up harga.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-3 h-100 hover-effect">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-shield-check fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Terverifikasi</h5>
                    <p class="text-muted small">Setiap unit mobil telah melalui proses inspeksi ketat oleh tim ahli.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-3 h-100 hover-effect">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-cash-coin fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Harga Wajar</h5>
                    <p class="text-muted small">Analisis harga berbasis data pasar untuk transparansi total.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-3 h-100 hover-effect">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-chat-dots-fill fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Komunitas</h5>
                    <p class="text-muted small">Bergabung dengan komunitas otomotif yang aktif dan suportif.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recommended Cars -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center">Rekomendasi Pilihan</h2>
        <div class="row g-4">
            <?php if(count($recommended_cars) > 0): ?>
                <?php foreach($recommended_cars as $car): ?>
                    <div class="col-md-3">
                        <div class="card card-car h-100 position-relative">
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
                            <img src="<?php echo $car['image_path'] ? $car['image_path'] : 'https://placehold.co/600x400?text=No+Image'; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h5>
                                <p class="card-text text-danger fw-bold">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></p>
                                <p class="card-text small text-muted">
                                    <i class="bi bi-calendar"></i> <?php echo $car['year']; ?> | 
                                    <i class="bi bi-speedometer2"></i> <?php echo number_format($car['kilometers']); ?> km
                                </p>
                                <a href="detail.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-danger w-100 stretched-link">Lihat Detail</a>
                            </div>
                            <div class="card-footer bg-white border-top-0">
                                <small class="text-muted">Penjual: <?php echo htmlspecialchars($car['username']); ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-muted">Belum ada rekomendasi saat ini.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- New Cars -->
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center">Mobil Terbaru</h2>
        <div class="row g-4">
            <?php if(count($new_cars) > 0): ?>
                <?php foreach($new_cars as $car): ?>
                    <div class="col-md-3">
                        <div class="card card-car h-100">
                            <img src="<?php echo $car['image_path'] ? $car['image_path'] : 'https://placehold.co/600x400?text=No+Image'; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h5>
                                <p class="card-text text-danger fw-bold">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></p>
                                <p class="card-text small text-muted">
                                    <i class="bi bi-calendar"></i> <?php echo $car['year']; ?> | 
                                    <i class="bi bi-speedometer2"></i> <?php echo number_format($car['kilometers']); ?> km
                                </p>
                                <a href="detail.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-dark w-100 stretched-link">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-muted">Belum ada mobil terbaru.</p>
            <?php endif; ?>
        </div>
        <div class="text-center mt-5">
            <a href="search.php" class="btn btn-danger btn-lg">Lihat Semua Mobil</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
