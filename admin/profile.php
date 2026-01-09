<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        if (!empty($password)) {
            // Update with password
            // In a real app, use password_hash($password, PASSWORD_DEFAULT)
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
            $stmt->execute([$username, $email, $password, $user_id]);
        } else {
            // Update without password
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            $stmt->execute([$username, $email, $user_id]);
        }
        
        // Update session
        $_SESSION['username'] = $username;
        $success_msg = "Profil berhasil diperbarui!";
    } catch (PDOException $e) {
        $error_msg = "Gagal memperbarui profil: " . $e->getMessage();
    }
}

// Fetch User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - MOKAS</title>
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
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-bold mb-0">Profil Saya</h2>
                    </div>

                    <?php if($success_msg): ?>
                        <div class="alert alert-success rounded-4 mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_msg; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($error_msg): ?>
                        <div class="alert alert-danger rounded-4 mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_msg; ?>
                        </div>
                    <?php endif; ?>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-dark text-white p-4 position-relative">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient opacity-50" style="background: linear-gradient(45deg, #dc3545, #212529);"></div>
                            <div class="d-flex align-items-center position-relative z-1">
                                <div class="bg-white rounded-circle d-flex justify-content-center align-items-center text-dark shadow-lg me-4" style="width: 80px; height: 80px; font-size: 2.5rem; border: 4px solid rgba(255,255,255,0.2);">
                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['username']); ?></h4>
                                    <span class="badge bg-white bg-opacity-25 border border-white border-opacity-25 rounded-pill fw-normal px-3">Administrator</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-muted small">Username</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-person text-muted"></i></span>
                                            <input type="text" name="username" class="form-control border-start-0 rounded-end-3" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-muted small">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-envelope text-muted"></i></span>
                                            <input type="email" name="email" class="form-control border-start-0 rounded-end-3" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-muted small">Ganti Password (Opsional)</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-key text-muted"></i></span>
                                            <input type="password" name="password" class="form-control border-start-0 rounded-end-3" placeholder="Kosongkan jika tidak ingin mengubah password">
                                        </div>
                                        <div class="form-text text-muted mt-2">
                                            <i class="bi bi-info-circle me-1"></i> Biarkan kosong jika Anda hanya ingin memperbarui informasi profil lainnya.
                                        </div>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold shadow-sm">
                                            <i class="bi bi-save me-2"></i> Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
