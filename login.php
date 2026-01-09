<?php
require_once 'config/database.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($user['role'] == 'verifier') {
            header("Location: verifier/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}

include 'includes/header.php';
// Navbar removed for full-screen layout
?>

<style>
    body { overflow: hidden; } /* Lock main scroll */
    .form-scroll-container {
        height: 100vh;
        overflow-y: auto; /* Allow internal scrolling if needed */
        scrollbar-width: none; /* Hide scrollbar Firefox */
    }
    .form-scroll-container::-webkit-scrollbar { 
        display: none; /* Hide scrollbar Chrome/Safari */
    }
</style>

<div class="container-fluid p-0 overflow-hidden" style="height: 100vh; background-color: #f8f9fa;">
    <div class="row g-0 h-100">
        <!-- Left Side: Login Form -->
        <div class="col-lg-5 bg-white position-relative shadow-lg z-2 form-scroll-container d-flex flex-column justify-content-center">
            <div class="p-4 p-md-5 mx-auto" style="max-width: 450px; width: 100%;">
                <div class="mb-4 text-center text-lg-start">
                    <a href="index.php" class="text-decoration-none mb-3 d-inline-block">
                        <span class="fs-3 fw-bold text-dark">MOKAS</span> <span class="fs-3 fw-bold text-danger">SEMARANG</span>
                    </a>
                    <h2 class="fw-bold text-dark display-6 mb-2 fs-3 fs-md-2">Selamat Datang Kembali</h2>
                    <p class="text-muted lead fs-6">Silakan masuk untuk mengelola akun Anda.</p>
                </div>

                <?php if($error): ?>
                    <div class="alert alert-danger d-flex align-items-center mb-4 border-0 rounded-4 shadow-sm bg-danger bg-opacity-10 text-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control rounded-4 border-0 bg-light" id="email" name="email" placeholder="name@example.com" required style="height: 60px;">
                        <label for="email" class="text-muted ps-4">Email Address</label>
                    </div>
                    <div class="form-floating mb-4">
                        <input type="password" class="form-control rounded-4 border-0 bg-light" id="password" name="password" placeholder="Password" required style="height: 60px;">
                        <label for="password" class="text-muted ps-4">Password</label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe">
                            <label class="form-check-label text-muted" for="rememberMe">Ingat Saya</label>
                        </div>
                        <a href="#" class="text-danger fw-bold text-decoration-none small">Lupa Password?</a>
                    </div>
                    
                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-danger btn-lg rounded-pill fw-bold py-3 shadow-sm hover-scale">
                            Masuk Sekarang <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0 text-muted">Belum punya akun? <a href="register.php" class="text-danger fw-bold text-decoration-none">Daftar Gratis</a></p>
                </div>

                <div class="mt-5 pt-4 text-center border-top">
                    <small class="text-muted">&copy; 2024 MOKAS Semarang. All rights reserved.</small>
                </div>
            </div>
        </div>

        <!-- Right Side: Image/Illustration -->
        <div class="col-lg-7 d-none d-lg-block position-relative bg-dark">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient opacity-75 z-1" style="background: linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.4));"></div>
            <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1920&auto=format&fit=crop" class="w-100 h-100 object-fit-cover" alt="Luxury Car Background">
            <div class="position-absolute bottom-0 start-0 w-100 p-5 z-2 text-white">
                <div class="mb-4" style="max-width: 600px;">
                    <h2 class="display-5 fw-bold mb-3">Temukan Mobil Impian Anda dengan Mudah dan Aman</h2>
                    <p class="lead text-white-50">Bergabunglah dengan ribuan penjual dan pembeli terpercaya di Semarang.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-scale {
    transition: transform 0.2s;
}
.hover-scale:hover {
    transform: scale(1.02);
}
</style>

<?php // Footer is intentionally omitted for full-screen layout ?>

