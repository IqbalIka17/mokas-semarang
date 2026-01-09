<?php
require_once 'config/database.php';
session_start();
include 'includes/header.php';
include 'includes/navbar.php';

// Handle Contact Form Submission
$success_msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // Save to database
    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success_msg = "Pesan Anda telah terkirim! Tim kami akan segera menghubungi Anda.";
        } catch (PDOException $e) {
            $error_msg = "Gagal mengirim pesan: " . $e->getMessage();
        }
    } else {
        $error_msg = "Harap lengkapi semua kolom.";
    }
}
?>

<!-- Hero Section -->
<div class="position-relative bg-dark text-white overflow-hidden py-5 mb-5">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center;"></div>
    <div class="container position-relative z-1 text-center py-5">
        <span class="badge bg-danger bg-opacity-75 backdrop-blur rounded-pill px-3 mb-3 fw-bold shadow-sm">CUSTOMER SUPPORT</span>
        <h1 class="display-3 fw-bold mb-3">Hubungi Kami</h1>
        <p class="lead text-white-50 mb-0 mx-auto" style="max-width: 600px;">Punya pertanyaan tentang jual beli mobil? Tim support MOKAS siap membantu Anda 24/7.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        <!-- Contact Info Card -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg rounded-5 h-100 bg-dark text-white overflow-hidden position-relative">
                <!-- Abstract Shapes -->
                <div class="position-absolute top-0 end-0 bg-danger opacity-25 rounded-circle blur-xl" style="width: 200px; height: 200px; transform: translate(30%, -30%);"></div>
                <div class="position-absolute bottom-0 start-0 bg-primary opacity-25 rounded-circle blur-xl" style="width: 200px; height: 200px; transform: translate(-30%, 30%);"></div>
                
                <div class="card-body p-5 position-relative z-1">
                    <h3 class="fw-bold mb-5">Informasi Kontak</h3>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="icon-box bg-white rounded-circle p-3 me-3 flex-shrink-0 shadow-sm d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                            <i class="bi bi-geo-alt-fill fs-4 text-danger"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-uppercase small ls-1 opacity-75">Alamat Kantor</h6>
                            <p class="mb-0 fw-light">Jl. Pemuda No. 123, Semarang Tengah<br>Kota Semarang, Jawa Tengah 50132</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="icon-box bg-white rounded-circle p-3 me-3 flex-shrink-0 shadow-sm d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                            <i class="bi bi-envelope-fill fs-4 text-danger"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-uppercase small ls-1 opacity-75">Email Support</h6>
                            <p class="mb-0 fw-light">support@mokas-semarang.com</p>
                            <p class="mb-0 fw-light">info@mokas-semarang.com</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-5">
                        <div class="icon-box bg-white rounded-circle p-3 me-3 flex-shrink-0 shadow-sm d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                            <i class="bi bi-telephone-fill fs-4 text-danger"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-uppercase small ls-1 opacity-75">Telepon & WhatsApp</h6>
                            <p class="mb-0 fw-light">+62 812 3456 7890 (CS 1)</p>
                            <p class="mb-0 fw-light">+62 812 9876 5432 (CS 2)</p>
                        </div>
                    </div>

                    <hr class="border-white border-opacity-25 my-4">

                    <h6 class="fw-bold mb-3 small text-uppercase ls-1 opacity-75">Ikuti Kami</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-btn bg-white bg-opacity-10 text-white rounded-circle d-flex align-items-center justify-content-center transition-all">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-btn bg-white bg-opacity-10 text-white rounded-circle d-flex align-items-center justify-content-center transition-all">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-btn bg-white bg-opacity-10 text-white rounded-circle d-flex align-items-center justify-content-center transition-all">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="social-btn bg-white bg-opacity-10 text-white rounded-circle d-flex align-items-center justify-content-center transition-all">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-5 p-4 h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-4 text-dark">Kirim Pesan</h3>
                    
                    <?php if(!empty($success_msg)): ?>
                        <div class="alert alert-success rounded-4 mb-4 d-flex align-items-center">
                            <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                            <div><?php echo $success_msg; ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if(!empty($error_msg)): ?>
                        <div class="alert alert-danger rounded-4 mb-4 d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                            <div><?php echo $error_msg; ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="name" class="form-control rounded-4 bg-light border-0" id="floatingName" placeholder="Nama" required>
                                    <label for="floatingName">Nama Lengkap</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" name="email" class="form-control rounded-4 bg-light border-0" id="floatingEmail" placeholder="Email" required>
                                    <label for="floatingEmail">Email Address</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <input type="text" name="subject" class="form-control rounded-4 bg-light border-0" id="floatingSubject" placeholder="Subjek" required>
                            <label for="floatingSubject">Subjek Pesan</label>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <textarea name="message" class="form-control rounded-4 bg-light border-0" id="floatingMessage" placeholder="Pesan" style="height: 150px" required></textarea>
                            <label for="floatingMessage">Tulis pesan Anda disini...</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="send_message" class="btn btn-danger btn-lg rounded-pill fw-bold py-3 shadow-sm hover-scale transition-all">
                                <span class="d-flex align-items-center justify-content-center">
                                    <i class="bi bi-send-fill me-2"></i> Kirim Pesan Sekarang
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.backdrop-blur {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}
.blur-xl {
    filter: blur(60px);
}
.ls-1 {
    letter-spacing: 1px;
}
.social-btn {
    width: 45px; 
    height: 45px;
    font-size: 1.2rem;
}
.social-btn:hover {
    background-color: #dc3545 !important; /* bg-danger */
    transform: translateY(-5px);
}
.transition-all {
    transition: all 0.3s ease;
}
.form-control:focus {
    box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1); /* Red glow */
    background-color: #fff !important;
}
</style>

<?php include 'includes/footer.php'; ?>
