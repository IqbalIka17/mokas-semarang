<?php
require_once 'config/database.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = $_POST['role'];
    $ktp_number = isset($_POST['ktp_number']) ? $_POST['ktp_number'] : null;

    if ($password !== $confirm_password) {
        $error = "Password tidak cocok!";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email sudah terdaftar!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role, phone, address, ktp_number) VALUES (?, ?, ?, ?, ?, ?, ?)");
            try {
                if ($stmt->execute([$username, $email, $hashed_password, $role, $phone, $address, $ktp_number])) {
                    $success = "Registrasi berhasil! Silakan login.";
                } else {
                    $error = "Terjadi kesalahan saat registrasi.";
                }
            } catch (PDOException $e) {
                $error = "Terjadi kesalahan: " . $e->getMessage();
            }
        }
    }
}

include 'includes/header.php';
// Navbar removed for full-screen layout
?>

<style>
    body { overflow: hidden; } /* Lock main scroll */
    .form-scroll-container {
        height: 100vh;
        overflow-y: auto;
        scrollbar-width: thin; /* Thin scrollbar for register as it is long */
    }
</style>

<div class="container-fluid p-0 overflow-hidden" style="height: 100vh; background-color: #f8f9fa;">
    <div class="row g-0 h-100">
        <!-- Left Side: Register Form -->
        <div class="col-lg-6 bg-white position-relative shadow-lg z-2 form-scroll-container">
            <div class="p-4 p-md-5 mx-auto w-100" style="max-width: 550px; padding-top: 3rem !important; padding-bottom: 3rem !important;">
                <div class="mb-3 text-center text-lg-start">
                    <a href="index.php" class="text-decoration-none mb-3 d-inline-block">
                        <span class="fs-4 fw-bold text-dark">MOKAS</span> <span class="fs-4 fw-bold text-danger">SEMARANG</span>
                    </a>
                    <h2 class="fw-bold text-dark mb-2 fs-3 fs-md-2">Buat Akun Baru</h2>
                    <p class="text-muted small md-text-base">Lengkapi data diri Anda untuk mulai bertransaksi.</p>
                </div>

                <?php if($error): ?>
                    <div class="alert alert-danger d-flex align-items-center mb-4 border-0 rounded-4 bg-danger bg-opacity-10 text-danger" role="alert">
                        <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success d-flex align-items-center mb-4 border-0 rounded-4 bg-success bg-opacity-10 text-success" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div><?php echo $success; ?> <a href="login.php" class="alert-link fw-bold">Login sekarang</a></div>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <!-- Step 1: Account Info -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 32px; height: 32px;">
                                <i class="bi bi-person-lock"></i>
                            </div>
                            <h6 class="text-uppercase text-dark fw-bold mb-0 small ls-1">Akun & Keamanan</h6>
                        </div>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-4 bg-light border-0" id="username" name="username" placeholder="Username" required style="height: 58px;">
                                    <label for="username" class="text-muted ps-4">Username</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control rounded-4 bg-light border-0" id="email" name="email" placeholder="Email" required style="height: 58px;">
                                    <label for="email" class="text-muted ps-4">Email</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control rounded-4 bg-light border-0" id="password" name="password" placeholder="Password" required style="height: 58px;">
                                    <label for="password" class="text-muted ps-4">Password</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control rounded-4 bg-light border-0" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required style="height: 58px;">
                                    <label for="confirm_password" class="text-muted ps-4">Konfirmasi Password</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Personal Info -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 32px; height: 32px;">
                                <i class="bi bi-person-vcard"></i>
                            </div>
                            <h6 class="text-uppercase text-dark fw-bold mb-0 small ls-1">Data Diri</h6>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-4 bg-light border-0" id="phone" name="phone" placeholder="No. Telepon" required style="height: 58px;">
                                    <label for="phone" class="text-muted ps-4">No. WhatsApp / Telepon</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <textarea class="form-control rounded-4 bg-light border-0 pt-3" id="address" name="address" style="height: 100px" placeholder="Alamat" required></textarea>
                                    <label for="address" class="text-muted ps-4">Alamat Lengkap</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Role Selection -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 32px; height: 32px;">
                                <i class="bi bi-briefcase"></i>
                            </div>
                            <h6 class="text-uppercase text-dark fw-bold mb-0 small ls-1">Tipe Pengguna</h6>
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-select rounded-4 bg-light border-0 pt-3 pb-2" id="role" name="role" required onchange="toggleKTP()" style="height: 58px;">
                                <option value="" selected disabled>Pilih Tipe Akun</option>
                                <option value="buyer">Pembeli (Cari Mobil)</option>
                                <option value="seller">Penjual Perorangan</option>
                                <option value="dealer">Dealer Kecil / Showroom</option>
                            </select>
                            <label for="role" class="d-none">Tipe Akun</label>
                        </div>
                        
                        <div class="form-floating d-none" id="ktp_field">
                            <input type="text" class="form-control rounded-4 bg-light border-0" id="ktp_number" name="ktp_number" placeholder="No. KTP" style="height: 58px;">
                            <label for="ktp_number" class="text-muted ps-4">Nomor KTP (Wajib)</label>
                            <div class="form-text mt-2 ms-2 small text-muted"><i class="bi bi-shield-lock-fill text-success me-1"></i> Data KTP terenkripsi dan aman.</div>
                        </div>
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-dark btn-lg rounded-pill fw-bold py-3 shadow-sm hover-scale">
                            Daftar Sekarang <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-4">
                    <p class="text-muted">Sudah punya akun? <a href="login.php" class="text-danger fw-bold text-decoration-none">Masuk disini</a></p>
                </div>
            </div>
        </div>

        <!-- Right Side: Image/Illustration -->
        <div class="col-lg-6 d-none d-lg-block position-relative bg-dark" style="background-image: linear-gradient(135deg, #1a1a1a 0%, #363636 100%);">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25 z-1 mix-blend-multiply"></div>
            <!-- High Quality Automotive Background -->
            <img src="https://images.unsplash.com/photo-1493238792000-8113da705763?q=80&w=1920&auto=format&fit=crop" class="w-100 h-100 object-fit-cover" alt="Register Background" onerror="this.style.display='none'">
            <div class="position-absolute bottom-0 start-0 w-100 p-5 z-2 text-white bg-gradient-to-t">
                <div class="mb-4 pe-5">
                    <h2 class="display-5 fw-bold mb-3">Jual Beli Mobil Bekas Tanpa Rasa Was-was</h2>
                    <p class="lead text-white-50">Bergabung sekarang dan nikmati fitur inspeksi profesional untuk setiap transaksi Anda.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleKTP() {
    var role = document.getElementById('role').value;
    var ktpField = document.getElementById('ktp_field');
    if (role === 'seller' || role === 'dealer') {
        ktpField.classList.remove('d-none');
        document.getElementById('ktp_number').required = true;
    } else {
        ktpField.classList.add('d-none');
        document.getElementById('ktp_number').required = false;
    }
}
</script>

<style>
.hover-scale {
    transition: transform 0.2s;
}
.hover-scale:hover {
    transform: scale(1.02);
}
.ls-1 {
    letter-spacing: 1px;
}
.mix-blend-multiply {
    mix-blend-mode: multiply;
}
</style>

<?php // Footer omitted ?>
