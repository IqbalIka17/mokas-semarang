<?php
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$car_id = $_GET['id'];

// Fetch Car Details
$stmt = $pdo->prepare("
    SELECT c.*, u.username, u.role, u.phone, u.address 
    FROM cars c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.id = ? AND c.status IN ('verified', 'sold')
");
$stmt->execute([$car_id]);
$car = $stmt->fetch();

if (!$car) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Mobil tidak ditemukan atau belum terverifikasi.</div></div>";
    include 'includes/footer.php';
    exit;
}

// Fetch Car Images
$stmt_img = $pdo->prepare("SELECT * FROM car_images WHERE car_id = ? ORDER BY is_primary DESC");
$stmt_img->execute([$car_id]);
$images = $stmt_img->fetchAll();

// Fetch Inspection Data (if any)
$stmt_insp = $pdo->prepare("SELECT * FROM inspections WHERE car_id = ? AND result = 'pass'");
$stmt_insp->execute([$car_id]);
$inspection = $stmt_insp->fetch();

// Price Analysis Logic
$avg_stmt = $pdo->prepare("
    SELECT AVG(price) as avg_price 
    FROM cars 
    WHERE brand = ? AND model = ? AND status = 'verified' AND id != ?
");
$avg_stmt->execute([$car['brand'], $car['model'], $car_id]);
$avg_price = $avg_stmt->fetchColumn();

$price_analysis = '';
$price_badge_class = 'bg-secondary';
$price_icon = 'bi-tag';

if ($avg_price > 0) {
    $diff_percentage = (($car['price'] - $avg_price) / $avg_price) * 100;

    if ($diff_percentage <= -10) {
        $price_analysis = 'Great Deal';
        $price_badge_class = 'bg-primary';
        $price_icon = 'bi-star-fill';
    } elseif ($diff_percentage <= 5) {
        $price_analysis = 'Harga Wajar';
        $price_badge_class = 'bg-success';
        $price_icon = 'bi-check-circle-fill';
    } else {
        $price_analysis = 'Di Atas Rata-rata';
        $price_badge_class = 'bg-warning text-dark';
        $price_icon = 'bi-arrow-up-circle-fill';
    }
} else {
    // Not enough data
    $price_analysis = 'Harga Wajar'; // Default assumption
    $price_badge_class = 'bg-success';
    $price_icon = 'bi-check-circle-fill';
}
?>

<div class="container mt-4 mb-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Beranda</a></li>
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Cari Mobil</a></li>
            <li class="breadcrumb-item active text-danger" aria-current="page"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Left Column: Gallery & Description -->
        <div class="col-lg-8">
            <!-- Image Carousel -->
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4">
                <div id="carCarousel" class="carousel slide" data-bs-ride="carousel">
                    <!-- Badges Overlay -->
                    <?php if (isset($car['package_type']) && $car['package_type'] == 'Platinum'): ?>
                        <div class="position-absolute top-0 start-0 m-3 d-flex gap-2 flex-wrap" style="z-index: 10;">
                            <span class="badge bg-warning text-dark d-flex align-items-center gap-2 shadow px-3 py-2 rounded-pill">
                                <i class="bi bi-crown-fill"></i> SUPER DEALER
                            </span>
                            <span class="badge bg-warning text-dark d-flex align-items-center gap-2 shadow px-3 py-2 rounded-pill">
                                <i class="bi bi-lightning-fill"></i> HIGHLIGHT
                            </span>
                        </div>
                    <?php elseif (isset($car['package_type']) && $car['package_type'] == 'Gold'): ?>
                        <div class="position-absolute top-0 start-0 m-3" style="z-index: 10;">
                            <span class="badge bg-warning text-dark d-flex align-items-center gap-2 shadow px-3 py-2 rounded-pill">
                                <i class="bi bi-lightning-fill"></i> HIGHLIGHT
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="carousel-inner">
                        <?php if(count($images) > 0): ?>
                            <?php foreach($images as $index => $img): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <img src="<?php echo $img['image_path']; ?>" class="d-block w-100" alt="Car Image" style="height: 500px; object-fit: cover;">
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="carousel-item active">
                                <img src="https://placehold.co/800x500?text=No+Image" class="d-block w-100" alt="No Image" style="height: 500px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if(count($images) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Description -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-file-text me-2 text-danger"></i>Deskripsi Penjual</h5>
                <p class="text-muted" style="line-height: 1.8;"><?php echo nl2br(htmlspecialchars($car['description'])); ?></p>
            </div>
            
            <!-- Inspection Report -->
            <?php if($inspection): ?>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white p-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-shield-check me-2"></i> Hasil Inspeksi MOKAS</h5>
                </div>
                <div class="card-body p-4 bg-success bg-opacity-10">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-clipboard-check text-success fs-3 me-3"></i>
                                <div>
                                    <h6 class="fw-bold text-success">Kondisi Fisik</h6>
                                    <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($inspection['condition_report'])); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
                                <i class="bi bi-file-earmark-check-fill text-success fs-2 me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Dokumen Valid</h6>
                                    <small class="text-muted">BPKB & STNK Asli</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
                                <i class="bi bi-tag-fill text-success fs-2 me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Harga Wajar</h6>
                                    <small class="text-muted">Sesuai Pasar</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Specs, Price, Seller -->
        <div class="col-lg-4">
            <!-- Price & Title Card -->
            <div class="card border-0 shadow-lg rounded-4 mb-4">
                <div class="card-body p-4">
                    <?php if($car['status'] == 'sold'): ?>
                        <div class="alert alert-danger fw-bold text-center rounded-3 mb-3">
                            <i class="bi bi-tag-fill me-2"></i> MOBIL SUDAH TERJUAL
                        </div>
                    <?php endif; ?>
                    <h6 class="text-muted mb-1"><?php echo $car['year']; ?> • <?php echo $car['transmission']; ?></h6>
                    <h3 class="fw-bold mb-3"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h3>
                    <h2 class="text-danger fw-bold mb-2">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></h2>
                    <div class="d-flex align-items-center">
                        <span class="badge <?php echo $price_badge_class; ?> rounded-pill px-3 py-2">
                            <i class="bi <?php echo $price_icon; ?> me-2"></i> <?php echo $price_analysis; ?>
                        </span>
                        <?php if($avg_price > 0): ?>
                            <small class="text-muted ms-2" style="font-size: 0.75rem;">(Rata-rata: Rp <?php echo number_format($avg_price, 0, ',', '.'); ?>)</small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Specs Grid -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Spesifikasi</h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <i class="bi bi-speedometer2 fs-4 text-danger d-block mb-1"></i>
                                <small class="text-muted d-block">Kilometer</small>
                                <span class="fw-bold"><?php echo number_format($car['kilometers']); ?></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <i class="bi bi-gear-wide-connected fs-4 text-danger d-block mb-1"></i>
                                <small class="text-muted d-block">Transmisi</small>
                                <span class="fw-bold"><?php echo $car['transmission']; ?></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <i class="bi bi-fuel-pump fs-4 text-danger d-block mb-1"></i>
                                <small class="text-muted d-block">Bahan Bakar</small>
                                <span class="fw-bold"><?php echo $car['fuel_type']; ?></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <i class="bi bi-calendar-event fs-4 text-danger d-block mb-1"></i>
                                <small class="text-muted d-block">Tahun</small>
                                <span class="fw-bold"><?php echo $car['year']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seller Info -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Informasi Penjual</h5>
                    <div class="d-flex align-items-center mb-4">
                        <a href="seller_profile.php?id=<?php echo $car['user_id']; ?>" class="text-decoration-none">
                            <div class="bg-dark rounded-circle text-white d-flex justify-content-center align-items-center me-3" style="width: 56px; height: 56px; font-size: 24px;">
                                <?php echo strtoupper(substr($car['username'], 0, 1)); ?>
                            </div>
                        </a>
                        <div>
                            <a href="seller_profile.php?id=<?php echo $car['user_id']; ?>" class="text-decoration-none text-dark">
                                <h6 class="fw-bold mb-0 fs-5"><?php echo htmlspecialchars($car['username']); ?></h6>
                            </a>
                            <span class="badge bg-secondary rounded-pill"><?php echo ucfirst($car['role']); ?></span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="d-flex align-items-start mb-2">
                            <i class="bi bi-geo-alt-fill text-danger me-2 mt-1"></i>
                            <span class="text-muted"><?php echo htmlspecialchars($car['address']); ?></span>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <?php if($car['status'] == 'sold'): ?>
                            <button class="btn btn-secondary rounded-pill fw-bold py-2 shadow-sm" disabled>
                                <i class="bi bi-x-circle me-2 fs-5 align-middle"></i> Tidak Tersedia
                            </button>
                        <?php else: ?>
                            <a href="https://wa.me/<?php echo $car['phone']; ?>?text=Halo, saya tertarik dengan mobil <?php echo $car['brand'] . ' ' . $car['model']; ?> di MOKAS Semarang." class="btn btn-success rounded-pill fw-bold py-2 shadow-sm hover-scale" target="_blank">
                                <i class="bi bi-whatsapp me-2 fs-5 align-middle"></i> Chat Penjual
                            </a>
                            <button class="btn btn-danger rounded-pill fw-bold py-2 shadow-sm hover-scale" data-bs-toggle="modal" data-bs-target="#bookingModal">
                                <i class="bi bi-calendar-check me-2 fs-5 align-middle"></i> Booking Lihat Unit
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Jadwalkan Lihat Unit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <form action="process_booking.php" method="POST">
                        <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                        
                        <div class="alert alert-light border rounded-3 d-flex align-items-center mb-3">
                            <div class="bg-white p-2 rounded border me-3">
                                <i class="bi bi-car-front-fill text-danger fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Unit yang akan dilihat:</small>
                                <span class="fw-bold"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?> (<?php echo $car['year']; ?>)</span>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">Tanggal</label>
                                <input type="date" name="booking_date" class="form-control rounded-3" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">Jam</label>
                                <select name="booking_time" class="form-select rounded-3" required>
                                    <option value="">Pilih Jam</option>
                                    <option value="09:00">09:00</option>
                                    <option value="10:00">10:00</option>
                                    <option value="11:00">11:00</option>
                                    <option value="13:00">13:00</option>
                                    <option value="14:00">14:00</option>
                                    <option value="15:00">15:00</option>
                                    <option value="16:00">16:00</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Pesan Tambahan (Opsional)</label>
                            <textarea name="message" class="form-control rounded-3" rows="3" placeholder="Contoh: Saya ingin test drive sekalian..."></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger rounded-pill fw-bold py-2">Kirim Permintaan Booking</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <i class="bi bi-lock-fill display-4 text-muted opacity-50"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Login Diperlukan</h5>
                        <p class="text-muted mb-4">Anda harus login terlebih dahulu untuk melakukan booking lihat unit.</p>
                        <div class="d-grid gap-2">
                            <a href="login.php" class="btn btn-danger rounded-pill fw-bold">Login Sekarang</a>
                            <a href="register.php" class="btn btn-outline-dark rounded-pill fw-bold">Daftar Akun</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
