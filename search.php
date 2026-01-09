<?php
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Initialize variables
$brand = $_GET['brand'] ?? '';
$model = $_GET['model'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$min_year = $_GET['min_year'] ?? '';
$max_year = $_GET['max_year'] ?? '';
$transmission = $_GET['transmission'] ?? '';
$fuel_type = $_GET['fuel_type'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

// Build Query
$where = "WHERE c.status = 'verified'";
$params = [];

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $q = $_GET['q'];
    $where .= " AND (c.brand LIKE ? OR c.model LIKE ? OR c.description LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
    $params[] = "%$q%";
}

if (!empty($brand)) {
    $where .= " AND c.brand = ?";
    $params[] = $brand;
}
if (!empty($model)) {
    $where .= " AND c.model LIKE ?";
    $params[] = "%$model%";
}
if (!empty($min_price)) {
    $where .= " AND c.price >= ?";
    $params[] = $min_price;
}
if (!empty($max_price)) {
    $where .= " AND c.price <= ?";
    $params[] = $max_price;
}
if (!empty($min_year)) {
    $where .= " AND c.year >= ?";
    $params[] = $min_year;
}
if (!empty($max_year)) {
    $where .= " AND c.year <= ?";
    $params[] = $max_year;
}
if (!empty($transmission)) {
    $where .= " AND c.transmission = ?";
    $params[] = $transmission;
}
if (!empty($fuel_type)) {
    $where .= " AND c.fuel_type = ?";
    $params[] = $fuel_type;
}

// Sorting
$order_by = "c.created_at DESC";
switch ($sort) {
    case 'price_asc': $order_by = "c.price ASC"; break;
    case 'price_desc': $order_by = "c.price DESC"; break;
    case 'year_desc': $order_by = "c.year DESC"; break;
    case 'year_asc': $order_by = "c.year ASC"; break;
    default: $order_by = "c.created_at DESC";
}

// Pagination
$limit = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Execute Query
try {
    // Main Query
    $sql = "SELECT c.*, ci.image_path, u.username, s.package_type 
            FROM cars c 
            JOIN users u ON c.user_id = u.id 
            LEFT JOIN car_images ci ON c.id = ci.car_id AND ci.is_primary = 1 
            LEFT JOIN subscriptions s ON u.id = s.user_id AND s.status = 'active' AND s.end_date >= NOW()
            $where 
            ORDER BY $order_by 
            LIMIT $limit OFFSET $offset";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $cars = $stmt->fetchAll();

    // Count Query for Pagination
    $stmt_count = $pdo->prepare("SELECT COUNT(*) FROM cars c $where");
    $stmt_count->execute($params);
    $total_cars = $stmt_count->fetchColumn();
    $total_pages = ceil($total_cars / $limit);

} catch (PDOException $e) {
    $cars = [];
    $total_pages = 0;
    $error = $e->getMessage();
}

// Get Brands for Filter
$brands = $pdo->query("SELECT DISTINCT brand FROM cars WHERE status='verified' ORDER BY brand")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="bg-light py-4">
    <div class="container">
        <div class="row">
            <!-- Filter Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 90px; z-index: 100;">
                    <div class="card-header bg-white py-3 border-0 rounded-top-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0"><i class="bi bi-funnel-fill text-danger me-2"></i>Filter</h5>
                            <a href="search.php" class="text-decoration-none small text-danger fw-bold">Reset</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="search.php" method="GET">
                            <?php if(isset($_GET['q'])): ?>
                                <input type="hidden" name="q" value="<?php echo htmlspecialchars($_GET['q']); ?>">
                            <?php endif; ?>

                            <!-- Brand -->
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Merk Mobil</label>
                                <select name="brand" class="form-select rounded-3">
                                    <option value="">Semua Merk</option>
                                    <?php foreach($brands as $b): ?>
                                        <option value="<?php echo $b; ?>" <?php echo ($brand == $b) ? 'selected' : ''; ?>><?php echo $b; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Model -->
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Model</label>
                                <input type="text" name="model" class="form-control rounded-3" placeholder="Contoh: Avanza" value="<?php echo htmlspecialchars($model); ?>">
                            </div>

                            <!-- Price Range -->
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Rentang Harga</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="number" name="min_price" class="form-control rounded-3" placeholder="Min" value="<?php echo htmlspecialchars($min_price); ?>">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_price" class="form-control rounded-3" placeholder="Max" value="<?php echo htmlspecialchars($max_price); ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Year Range -->
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tahun</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="number" name="min_year" class="form-control rounded-3" placeholder="Dari" value="<?php echo htmlspecialchars($min_year); ?>">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_year" class="form-control rounded-3" placeholder="Sampai" value="<?php echo htmlspecialchars($max_year); ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Transmission -->
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Transmisi</label>
                                <select name="transmission" class="form-select rounded-3">
                                    <option value="">Semua</option>
                                    <option value="Manual" <?php echo ($transmission == 'Manual') ? 'selected' : ''; ?>>Manual</option>
                                    <option value="Automatic" <?php echo ($transmission == 'Automatic') ? 'selected' : ''; ?>>Automatic</option>
                                </select>
                            </div>

                            <!-- Fuel Type -->
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-muted text-uppercase">Bahan Bakar</label>
                                <select name="fuel_type" class="form-select rounded-3">
                                    <option value="">Semua</option>
                                    <option value="Bensin" <?php echo ($fuel_type == 'Bensin') ? 'selected' : ''; ?>>Bensin</option>
                                    <option value="Diesel" <?php echo ($fuel_type == 'Diesel') ? 'selected' : ''; ?>>Diesel</option>
                                    <option value="Hybrid" <?php echo ($fuel_type == 'Hybrid') ? 'selected' : ''; ?>>Hybrid</option>
                                    <option value="Listrik" <?php echo ($fuel_type == 'Listrik') ? 'selected' : ''; ?>>Listrik</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-dark w-100 rounded-pill fw-bold py-2">
                                <i class="bi bi-search me-2"></i>Terapkan Filter
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Results -->
            <div class="col-lg-9">
                <!-- Header Results -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 bg-white p-3 rounded-4 shadow-sm border">
                    <div class="mb-3 mb-md-0">
                        <h4 class="fw-bold mb-1">Hasil Pencarian</h4>
                        <p class="text-muted mb-0 small">Menampilkan <?php echo count($cars); ?> dari <?php echo $total_cars; ?> mobil ditemukan</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <label class="me-2 small fw-bold text-muted text-nowrap">Urutkan:</label>
                        <select class="form-select form-select-sm rounded-pill border-secondary" style="width: 180px;" onchange="location = this.value;">
                            <option value="<?php echo http_build_query(array_merge($_GET, ['sort' => 'newest'])); ?>" <?php echo ($sort == 'newest') ? 'selected' : ''; ?>>Terbaru</option>
                            <option value="<?php echo http_build_query(array_merge($_GET, ['sort' => 'price_asc'])); ?>" <?php echo ($sort == 'price_asc') ? 'selected' : ''; ?>>Harga Terendah</option>
                            <option value="<?php echo http_build_query(array_merge($_GET, ['sort' => 'price_desc'])); ?>" <?php echo ($sort == 'price_desc') ? 'selected' : ''; ?>>Harga Tertinggi</option>
                            <option value="<?php echo http_build_query(array_merge($_GET, ['sort' => 'year_desc'])); ?>" <?php echo ($sort == 'year_desc') ? 'selected' : ''; ?>>Tahun Terbaru</option>
                        </select>
                    </div>
                </div>

                <?php if(count($cars) > 0): ?>
                    <div class="row g-4">
                        <?php foreach($cars as $car): ?>
                            <div class="col-md-6 col-xl-4">
                                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-hover">
                                    <div class="position-relative">
                                        <img src="<?php echo $car['image_path'] ? $car['image_path'] : 'https://placehold.co/600x400?text=No+Image'; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($car['brand']); ?>" style="height: 200px; object-fit: cover;">
                                        
                                        <!-- Badges -->
                                        <div class="position-absolute top-0 start-0 p-2 w-100 d-flex justify-content-between">
                                            <span class="badge bg-white text-dark shadow-sm rounded-pill px-3">
                                                <i class="bi bi-calendar4 me-1"></i> <?php echo $car['year']; ?>
                                            </span>
                                            <?php if ($car['package_type'] == 'Platinum'): ?>
                                                <span class="badge bg-dark text-warning border border-warning shadow-sm rounded-pill px-2">
                                                    <i class="bi bi-star-fill"></i> SUPER DEALER
                                                </span>
                                            <?php elseif ($car['package_type'] == 'Gold'): ?>
                                                <span class="badge bg-warning text-dark shadow-sm rounded-pill px-2">
                                                    <i class="bi bi-star-fill"></i> GOLD SELLER
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="card-body p-3">
                                        <h5 class="card-title fw-bold mb-1 text-truncate"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h5>
                                        <p class="text-danger fw-bold fs-5 mb-2">Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></p>
                                        
                                        <div class="row g-2 text-muted small mb-3">
                                            <div class="col-6">
                                                <i class="bi bi-speedometer2 me-1"></i> <?php echo number_format($car['kilometers']); ?> km
                                            </div>
                                            <div class="col-6">
                                                <i class="bi bi-gear-wide-connected me-1"></i> <?php echo $car['transmission']; ?>
                                            </div>
                                        </div>
                                        
                                        <hr class="my-2 border-light">
                                        
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded-circle d-flex justify-content-center align-items-center text-secondary border" style="width: 30px; height: 30px; font-size: 12px;">
                                                    <?php echo strtoupper(substr($car['username'], 0, 1)); ?>
                                                </div>
                                                <span class="small text-muted ms-2 text-truncate" style="max-width: 80px;"><?php echo htmlspecialchars($car['username']); ?></span>
                                            </div>
                                            <a href="detail.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                                Detail <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if($total_pages > 1): ?>
                        <nav class="mt-5">
                            <ul class="pagination justify-content-center">
                                <?php 
                                    // Helper to keep query params
                                    $queryParams = $_GET;
                                    unset($queryParams['page']);
                                    $queryString = http_build_query($queryParams);
                                ?>
                                
                                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link rounded-pill px-3 mx-1 border-0 shadow-sm" href="?page=<?php echo $page-1; ?>&<?php echo $queryString; ?>">Previous</a>
                                </li>
                                
                                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link rounded-circle mx-1 border-0 shadow-sm d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;" href="?page=<?php echo $i; ?>&<?php echo $queryString; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                
                                <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                    <a class="page-link rounded-pill px-3 mx-1 border-0 shadow-sm" href="?page=<?php echo $page+1; ?>&<?php echo $queryString; ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="text-center py-5">
                        <img src="assets/images/no-result.svg" alt="No Result" class="mb-4" style="max-width: 200px; opacity: 0.5;">
                        <h4 class="fw-bold text-muted">Mobil tidak ditemukan</h4>
                        <p class="text-muted">Coba ubah kata kunci atau kurangi filter pencarian Anda.</p>
                        <a href="search.php" class="btn btn-danger rounded-pill px-4 mt-2">Reset Filter</a>
                    </div>
                <?php endif; ?>
            </div>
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
.pagination .page-item.active .page-link {
    background-color: #dc3545;
    border-color: #dc3545;
}
.pagination .page-link {
    color: #333;
}
.pagination .page-link:hover {
    background-color: #f8f9fa;
    color: #dc3545;
}
</style>

<?php include 'includes/footer.php'; ?>
