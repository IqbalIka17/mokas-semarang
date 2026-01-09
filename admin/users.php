<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$success_msg = '';
$error_msg = '';

// Create Verifier Action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_verifier'])) {
    // ... existing verifier code ...
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $error_msg = "Email sudah terdaftar!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'verifier')");
        if ($stmt->execute([$username, $email, $password])) {
            $success_msg = "Akun Verifier berhasil dibuat!";
        } else {
            $error_msg = "Gagal membuat akun.";
        }
    }
}

// Handle User Actions (Suspend, Unsuspend, Ban, Delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $uid = $_GET['id'];
    
    // Prevent admin from banning themselves
    if ($uid == $_SESSION['user_id']) {
        echo "<script>alert('Anda tidak bisa mengubah status akun sendiri!'); window.location='users.php';</script>";
        exit;
    }

    if ($action == 'delete') {
        // Permanent Delete
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$uid]);
        $success_msg = "User berhasil dihapus permanen.";
    } elseif ($action == 'suspend') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'suspended' WHERE id = ?");
        $stmt->execute([$uid]);
        $success_msg = "User berhasil disuspend sementara.";
    } elseif ($action == 'ban') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'banned' WHERE id = ?");
        $stmt->execute([$uid]);
        $success_msg = "User berhasil diblokir.";
    } elseif ($action == 'unsuspend' || $action == 'activate') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        $stmt->execute([$uid]);
        $success_msg = "Status user berhasil diaktifkan kembali.";
    }
}

// Fetch All Users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Admin MOKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="d-flex">
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4" style="margin-left: 280px;">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Manajemen Pengguna</h2>
                    <p class="text-muted mb-0">Kelola data user, seller, dealer, dan verifier.</p>
                </div>
                <button class="btn btn-primary rounded-pill fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addVerifierModal">
                    <i class="bi bi-person-badge-fill me-2"></i> Tambah Verifier
                </button>
            </div>

            <?php if($success_msg): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if($error_msg): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary text-uppercase small">
                                <tr>
                                    <th class="ps-4 py-3">User Info</th>
                                    <th>Role</th>
                                    <th>Kontak</th>
                                    <th>Bergabung</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle d-flex justify-content-center align-items-center text-secondary me-3 border" style="width: 40px; height: 40px;">
                                                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($user['username']); ?></div>
                                                <div class="d-flex align-items-center gap-1">
                                                    <small class="text-muted">ID: #<?php echo $user['id']; ?></small>
                                                    <?php if($user['status'] == 'suspended'): ?>
                                                        <span class="badge bg-warning text-dark" style="font-size: 0.6rem;">Suspended</span>
                                                    <?php elseif($user['status'] == 'banned'): ?>
                                                        <span class="badge bg-danger" style="font-size: 0.6rem;">Banned</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                            $badge_class = 'bg-secondary';
                                            if($user['role'] == 'admin') $badge_class = 'bg-dark';
                                            if($user['role'] == 'seller') $badge_class = 'bg-primary';
                                            if($user['role'] == 'dealer') $badge_class = 'bg-warning text-dark';
                                            if($user['role'] == 'verifier') $badge_class = 'bg-info text-dark';
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?> rounded-pill px-3"><?php echo ucfirst($user['role']); ?></span>
                                    </td>
                                    <td>
                                        <div class="small"><i class="bi bi-envelope me-1"></i> <?php echo htmlspecialchars($user['email']); ?></div>
                                        <?php if($user['phone']): ?>
                                            <div class="small text-muted"><i class="bi bi-telephone me-1"></i> <?php echo htmlspecialchars($user['phone']); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small text-muted"><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                                    <td class="text-end pe-4">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                                Kelola <i class="bi bi-chevron-down ms-1"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $user['id']; ?>">
                                                        <i class="bi bi-eye me-2 text-primary"></i> Lihat Detail
                                                    </a>
                                                </li>
                                                <?php if($user['role'] != 'admin'): ?>
                                                    <li><hr class="dropdown-divider"></li>
                                                    
                                                    <?php if($user['status'] == 'active'): ?>
                                                        <li><a class="dropdown-item text-warning" href="?action=suspend&id=<?php echo $user['id']; ?>" onclick="return confirm('Suspend user ini sementara?')"><i class="bi bi-pause-circle me-2"></i> Suspend User</a></li>
                                                        <li><a class="dropdown-item text-danger" href="?action=ban&id=<?php echo $user['id']; ?>" onclick="return confirm('Blokir user ini permanen?')"><i class="bi bi-slash-circle me-2"></i> Blokir User</a></li>
                                                    <?php elseif($user['status'] == 'suspended'): ?>
                                                        <li><a class="dropdown-item text-success" href="?action=unsuspend&id=<?php echo $user['id']; ?>"><i class="bi bi-play-circle me-2"></i> Unsuspend</a></li>
                                                        <li><a class="dropdown-item text-danger" href="?action=ban&id=<?php echo $user['id']; ?>" onclick="return confirm('Blokir user ini permanen?')"><i class="bi bi-slash-circle me-2"></i> Blokir User</a></li>
                                                    <?php elseif($user['status'] == 'banned'): ?>
                                                        <li><a class="dropdown-item text-success" href="?action=activate&id=<?php echo $user['id']; ?>"><i class="bi bi-check-circle me-2"></i> Aktifkan Kembali</a></li>
                                                    <?php endif; ?>

                                                    <li><a class="dropdown-item text-danger" href="?action=delete&id=<?php echo $user['id']; ?>" onclick="return confirm('Hapus user ini secara permanen? Data tidak bisa dikembalikan.')"><i class="bi bi-trash me-2"></i> Hapus Permanen</a></li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>

                                        <!-- User Detail Modal (New Design) -->
                                        <div class="modal fade" id="detailModal<?php echo $user['id']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                                                    <div class="row g-0">
                                                        <!-- Left Sidebar: Identity -->
                                                        <div class="col-md-5 bg-light d-flex flex-column align-items-center justify-content-center p-5 text-center border-end">
                                                            <div class="position-relative mb-4">
                                                                <div class="bg-white rounded-circle d-flex justify-content-center align-items-center text-dark shadow-sm" style="width: 120px; height: 120px; font-size: 3rem;">
                                                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                                                </div>
                                                                <span class="position-absolute bottom-0 end-0 p-2 bg-success border border-light rounded-circle">
                                                                    <span class="visually-hidden">Active</span>
                                                                </span>
                                                            </div>
                                                            <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['username']); ?></h4>
                                                            <div class="mb-4">
                                                                <span class="badge bg-dark rounded-pill px-3 py-2 text-uppercase ls-1" style="font-size: 0.7rem;"><?php echo $user['role']; ?></span>
                                                            </div>
                                                            
                                                            <div class="w-100 mt-auto">
                                                                <div class="d-flex justify-content-between border-top pt-3 w-100">
                                                                    <div class="text-center w-50 border-end">
                                                                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.65rem;">ID User</small>
                                                                        <span class="fw-bold text-dark">#<?php echo $user['id']; ?></span>
                                                                    </div>
                                                                    <div class="text-center w-50">
                                                                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.65rem;">Bergabung</small>
                                                                        <span class="fw-bold text-dark"><?php echo date('d M Y', strtotime($user['created_at'])); ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Right Content: Details -->
                                                        <div class="col-md-7 p-5 bg-white position-relative text-start">
                                                            <button type="button" class="btn-close position-absolute top-0 end-0 m-4" data-bs-dismiss="modal"></button>
                                                            
                                                            <h6 class="text-uppercase text-muted fw-bold mb-4 ls-1 small text-start">Detail Kontak</h6>
                                                            
                                                            <div class="mb-4 w-100">
                                                                <label class="small text-muted fw-bold mb-1 d-block text-start">Email Address</label>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                                                                        <i class="bi bi-envelope"></i>
                                                                    </div>
                                                                    <span class="fw-medium text-dark"><?php echo htmlspecialchars($user['email']); ?></span>
                                                                </div>
                                                            </div>

                                                            <div class="mb-4 w-100">
                                                                <label class="small text-muted fw-bold mb-1 d-block text-start">Nomor Telepon</label>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-success bg-opacity-10 text-success rounded p-2 me-3">
                                                                        <i class="bi bi-telephone"></i>
                                                                    </div>
                                                                    <span class="fw-medium text-dark"><?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : '<span class="text-muted">-</span>'; ?></span>
                                                                </div>
                                                            </div>

                                                            <div class="mb-4 w-100">
                                                                <label class="small text-muted fw-bold mb-1 d-block text-start">Alamat Lengkap</label>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="bg-danger bg-opacity-10 text-danger rounded p-2 me-3 flex-shrink-0">
                                                                        <i class="bi bi-geo-alt"></i>
                                                                    </div>
                                                                    <span class="fw-medium text-dark lh-sm text-start"><?php echo !empty($user['address']) ? nl2br(htmlspecialchars($user['address'])) : '<span class="text-muted">-</span>'; ?></span>
                                                                </div>
                                                            </div>

                                                            <div class="mt-5 d-flex gap-2">
                                                                <button class="btn btn-outline-dark rounded-pill px-4 btn-sm fw-bold">Edit User</button>
                                                                <button class="btn btn-light text-danger rounded-pill px-4 btn-sm fw-bold">Reset Password</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Create Verifier -->
<div class="modal fade" id="addVerifierModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Akun Verifier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-4">Akun verifier digunakan oleh staff untuk melakukan inspeksi mobil.</p>
                <form action="" method="POST">
                    <input type="hidden" name="create_verifier" value="1">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" required>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill py-2 fw-bold">Buat Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.backdrop-blur {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}
.ls-1 {
    letter-spacing: 1px;
}
.hover-bg-light:hover {
    background-color: #f8f9fa !important;
}
.transition-all {
    transition: all 0.2s ease;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
