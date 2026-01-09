<?php
require_once 'config/database.php';
session_start();

// Check if user is logged in and is a seller/dealer
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'seller' && $_SESSION['role'] != 'dealer')) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];

    // Check car limit
    $stmt_count = $pdo->prepare("SELECT COUNT(*) FROM cars WHERE user_id = ?");
    $stmt_count->execute([$user_id]);
    $current_cars = $stmt_count->fetchColumn();

    $stmt_sub = $pdo->prepare("SELECT package_type FROM subscriptions WHERE user_id = ? AND status = 'active' AND end_date >= NOW()");
    $stmt_sub->execute([$user_id]);
    $subscription = $stmt_sub->fetch();

    $limit = 1; // Default limit
    if ($subscription) {
        switch ($subscription['package_type']) {
            case 'Silver': $limit = 5; break;
            case 'Gold': $limit = 15; break;
            case 'Platinum': $limit = 30; break;
        }
    }

    if ($current_cars >= $limit) {
        $error = "Anda telah mencapai batas maksimal iklan ($limit mobil). <a href='langganan.php' class='alert-link'>Upgrade paket langganan Anda</a> untuk menambah slot.";
    } else {
        $brand = $_POST['brand'];
        $model = $_POST['model'];
        $year = $_POST['year'];
        $transmission = $_POST['transmission'];
        $kilometers = $_POST['kilometers'];
        $fuel_type = $_POST['fuel_type'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        
        // Insert car data
        $stmt = $pdo->prepare("INSERT INTO cars (user_id, brand, model, year, transmission, kilometers, fuel_type, description, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        try {
            if ($stmt->execute([$user_id, $brand, $model, $year, $transmission, $kilometers, $fuel_type, $description, $price])) {
                $car_id = $pdo->lastInsertId();
                
                // Handle Image Uploads (Max 7)
                if (isset($_FILES['images'])) {
                    $total_files = count($_FILES['images']['name']);
                    $uploaded_count = 0;
                    
                    for($i=0; $i < $total_files; $i++) {
                        if ($i >= 7) break; // Limit 7
                        
                        $file_name = $_FILES['images']['name'][$i];
                        $file_tmp = $_FILES['images']['tmp_name'][$i];
                        $file_type = $_FILES['images']['type'][$i];
                        $file_error = $_FILES['images']['error'][$i];
                        
                        if ($file_error === 0) {
                            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                            $allowed = array('jpg', 'jpeg', 'png', 'webp');
                            
                            if (in_array($file_ext, $allowed)) {
                                $new_file_name = uniqid('', true) . "." . $file_ext;
                                $upload_dir = 'uploads/';
                                
                                if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                                    $is_primary = ($i == 0) ? 1 : 0;
                                    $stmt_img = $pdo->prepare("INSERT INTO car_images (car_id, image_path, is_primary) VALUES (?, ?, ?)");
                                    $stmt_img->execute([$car_id, $upload_dir . $new_file_name, $is_primary]);
                                    $uploaded_count++;
                                }
                            }
                        }
                    }
                }
                
                $success = "Data mobil berhasil disimpan! Silakan upload dokumen verifikasi.";
                // Redirect to upload document page
                header("Location: upload_dokumen.php?id=" . $car_id);
                exit;
            } else {
                $error = "Gagal menyimpan data mobil.";
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-gradient bg-danger text-white p-4 rounded-top-4">
                    <h3 class="mb-0 fw-bold"><i class="bi bi-car-front-fill me-2"></i> Jual Mobil Anda</h3>
                    <p class="mb-0 text-white-50">Isi detail mobil dengan lengkap untuk menarik pembeli.</p>
                </div>
                <div class="card-body p-5">
                    <?php if($error): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div><?php echo $error; ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if($success): ?>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div><?php echo $success; ?> <a href="index.php" class="alert-link">Kembali ke Dashboard</a></div>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <h5 class="text-danger mb-4 pb-2 border-bottom"><i class="bi bi-info-circle me-2"></i> Informasi Utama</h5>
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="brand" name="brand" placeholder="Toyota" required>
                                    <label for="brand">Merk Mobil (Contoh: Toyota)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="model" name="model" placeholder="Avanza G" required>
                                    <label for="model">Model & Tipe (Contoh: Avanza G)</label>
                                </div>
                            </div>
                        </div>

                        <h5 class="text-danger mb-4 pb-2 border-bottom"><i class="bi bi-sliders me-2"></i> Spesifikasi Kendaraan</h5>
                        <div class="row g-4 mb-4">
                            <div class="col-md-3">
                                <div class="form-floating">
                                    <input type="number" class="form-control" id="year" name="year" min="1900" max="<?php echo date('Y'); ?>" placeholder="2020" required>
                                    <label for="year">Tahun Pembuatan</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">
                                    <select class="form-select" id="transmission" name="transmission" required>
                                        <option value="" disabled selected>Pilih Transmisi</option>
                                        <option value="Manual">Manual</option>
                                        <option value="Automatic">Automatic</option>
                                    </select>
                                    <label for="transmission">Transmisi</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">
                                    <select class="form-select" id="fuel_type" name="fuel_type" required>
                                        <option value="" disabled selected>Pilih BBM</option>
                                        <option value="Bensin">Bensin</option>
                                        <option value="Diesel">Diesel</option>
                                        <option value="Hybrid">Hybrid</option>
                                        <option value="Listrik">Listrik</option>
                                    </select>
                                    <label for="fuel_type">Bahan Bakar</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">
                                    <input type="number" class="form-control" id="kilometers" name="kilometers" placeholder="50000" required>
                                    <label for="kilometers">Kilometer (KM)</label>
                                </div>
                            </div>
                        </div>

                        <h5 class="text-danger mb-4 pb-2 border-bottom"><i class="bi bi-tag me-2"></i> Harga & Kondisi</h5>
                        <div class="row g-4 mb-4">
                            <div class="col-md-12">
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light fw-bold">Rp</span>
                                    <input type="number" class="form-control" id="price" name="price" placeholder="Harga Jual (Contoh: 150000000)" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <textarea class="form-control" id="description" name="description" style="height: 150px" placeholder="Deskripsi" required></textarea>
                                    <label for="description">Deskripsi Lengkap (Kondisi mesin, bodi, riwayat servis, dll)</label>
                                </div>
                            </div>
                        </div>

                        <h5 class="text-danger mb-4 pb-2 border-bottom"><i class="bi bi-images me-2"></i> Galeri Foto</h5>
                        <div class="mb-4">
                            <div class="bg-light p-4 rounded-3 border border-dashed text-center">
                                <i class="bi bi-cloud-arrow-up display-4 text-muted mb-3"></i>
                                <div class="mb-3">
                                    <label for="images" class="form-label d-block fw-bold mb-2">Upload Foto Mobil</label>
                                    <input type="file" class="form-control w-75 mx-auto" id="images" name="images[]" multiple accept="image/*" required>
                                </div>
                                <div class="form-text text-muted">Format: JPG, PNG, WEBP. Maksimal 7 foto berkualitas tinggi.</div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger btn-lg rounded-pill fw-bold py-3">
                                <i class="bi bi-send-check-fill me-2"></i> Pasang Iklan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
