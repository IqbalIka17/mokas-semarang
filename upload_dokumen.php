<?php
require_once 'config/database.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$car_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Verify that the car belongs to the logged-in user
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ? AND user_id = ?");
$stmt->execute([$car_id, $user_id]);
$car = $stmt->fetch();

if (!$car) {
    echo "Mobil tidak ditemukan atau Anda tidak memiliki akses.";
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uploaded_files = [];
    $upload_dir = 'uploads/';
    $allowed = array('jpg', 'jpeg', 'png', 'webp');
    $has_error = false;

    // Function to handle upload
    function uploadFile($file, $prefix, $dir, $allowed_ext) {
        if ($file['error'] === 0) {
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($file_ext, $allowed_ext)) {
                $new_name = $prefix . '_' . uniqid() . '.' . $file_ext;
                if (move_uploaded_file($file['tmp_name'], $dir . $new_name)) {
                    return $dir . $new_name;
                }
            }
        }
        return false;
    }

    // Upload BPKB
    if (isset($_FILES['bpkb']) && $_FILES['bpkb']['error'] == 0) {
        $bpkb_path = uploadFile($_FILES['bpkb'], 'bpkb', $upload_dir, $allowed);
        if ($bpkb_path) {
            $uploaded_files['bpkb'] = $bpkb_path;
        } else {
            $error = "Gagal upload BPKB. Pastikan format JPG/PNG.";
            $has_error = true;
        }
    } else {
        $error = "Foto BPKB wajib diupload.";
        $has_error = true;
    }

    // Upload STNK
    if (!$has_error && isset($_FILES['stnk']) && $_FILES['stnk']['error'] == 0) {
        $stnk_path = uploadFile($_FILES['stnk'], 'stnk', $upload_dir, $allowed);
        if ($stnk_path) {
            $uploaded_files['stnk'] = $stnk_path;
        } else {
            $error = "Gagal upload STNK. Pastikan format JPG/PNG.";
            $has_error = true;
        }
    } else {
        if(!$has_error) $error = "Foto STNK wajib diupload.";
        $has_error = true;
    }

    if (!$has_error) {
        // Update Database
        $stmt_update = $pdo->prepare("UPDATE cars SET bpkb_image = ?, stnk_image = ? WHERE id = ?");
        if ($stmt_update->execute([$uploaded_files['bpkb'], $uploaded_files['stnk'], $car_id])) {
            $success = "Berkas berhasil dikirim! Mobil Anda sedang dalam proses verifikasi.";
            // Redirect after 2 seconds
            header("refresh:2;url=index.php");
        } else {
            $error = "Terjadi kesalahan database.";
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-gradient bg-dark text-white p-4 rounded-top-4">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-file-earmark-lock2-fill me-2"></i> Verifikasi Dokumen</h4>
                    <p class="mb-0 text-white-50">Upload dokumen asli untuk validasi keamanan.</p>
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
                            <div><?php echo $success; ?></div>
                        </div>
                        <div class="text-center mt-3">
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="text-muted mt-2">Mengalihkan ke Dashboard...</p>
                        </div>
                    <?php else: ?>
                    
                        <div class="alert alert-warning d-flex align-items-start" role="alert">
                            <i class="bi bi-shield-lock-fill me-3 fs-4"></i>
                            <div>
                                <strong>Privasi Terjamin!</strong><br>
                                Foto dokumen BPKB dan STNK hanya dapat dilihat oleh Tim Verifikasi MOKAS dan tidak akan dipublikasikan ke pembeli.
                            </div>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label for="bpkb" class="form-label fw-bold">Foto BPKB (Asli)</label>
                                <div class="bg-light p-3 rounded border border-dashed text-center">
                                    <input type="file" class="form-control" id="bpkb" name="bpkb" accept="image/*" required>
                                    <div class="form-text mt-2">Pastikan nomor BPKB terlihat jelas.</div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="stnk" class="form-label fw-bold">Foto STNK (Asli)</label>
                                <div class="bg-light p-3 rounded border border-dashed text-center">
                                    <input type="file" class="form-control" id="stnk" name="stnk" accept="image/*" required>
                                    <div class="form-text mt-2">Foto STNK bagian pajak yang masih berlaku.</div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-5">
                                <button type="submit" class="btn btn-success btn-lg rounded-pill fw-bold py-3">
                                    <i class="bi bi-upload me-2"></i> Kirim Berkas
                                </button>
                                <a href="index.php" class="btn btn-outline-secondary rounded-pill fw-bold">Lewati (Simpan sebagai Draft)</a>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
