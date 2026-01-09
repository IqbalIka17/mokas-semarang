<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-3 shadow-sm">
  <div class="container">
    <!-- Logo (Left) -->
    <a class="navbar-brand py-0" href="index.php">
        <img src="background.png" alt="MOKAS SEMARANG" style="height: 80px; object-fit: contain;">
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Centered Menu -->
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item px-2">
          <a class="nav-link <?php echo $current_page == 'index.php' ? 'active fw-bold text-danger' : ''; ?>" href="index.php">Beranda</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link <?php echo $current_page == 'search.php' ? 'active fw-bold text-danger' : ''; ?>" href="search.php">Cari Mobil</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link <?php echo $current_page == 'community.php' ? 'active fw-bold text-danger' : ''; ?>" href="community.php">Komunitas</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link <?php echo $current_page == 'about.php' ? 'active fw-bold text-danger' : ''; ?>" href="about.php">Tentang Kami</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link <?php echo $current_page == 'contact.php' ? 'active fw-bold text-danger' : ''; ?>" href="contact.php">Kontak</a>
        </li>
      </ul>

      <!-- Right Menu (User/Auth) -->
      <ul class="navbar-nav">
        <?php if(isset($_SESSION['user_id'])): ?>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                    <div class="bg-secondary rounded-circle d-flex justify-content-center align-items-center text-white" style="width: 32px; height: 32px; font-size: 14px;">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2">
                    <li><a class="dropdown-item py-2" href="profile.php"><i class="bi bi-person me-2"></i> Profile</a></li>
                    <?php if($_SESSION['role'] == 'seller' || $_SESSION['role'] == 'dealer'): ?>
                        <li><a class="dropdown-item rounded-3 py-2" href="jual.php"><i class="bi bi-plus-circle me-2 text-success"></i> Pasang Iklan</a></li>
                        <li><a class="dropdown-item rounded-3 py-2" href="seller_bookings.php"><i class="bi bi-calendar-check me-2 text-danger"></i> Permintaan Booking</a></li>
                        <li><a class="dropdown-item rounded-3 py-2" href="langganan.php"><i class="bi bi-star-fill me-2 text-warning"></i> Paket Langganan</a></li>
                    <?php endif; ?>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <li><a class="dropdown-item py-2" href="admin/dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Admin Panel</a></li>
                    <?php endif; ?>
                    <?php if($_SESSION['role'] == 'verifier'): ?>
                        <li><a class="dropdown-item py-2" href="verifier/dashboard.php"><i class="bi bi-shield-check me-2"></i> Verification Panel</a></li>
                    <?php endif; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger py-2" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                </ul>
            </li>
        <?php else: ?>
            <li class="nav-item me-2">
                <a class="btn btn-light text-dark px-4 rounded-pill fw-bold" href="login.php">Masuk</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-danger text-white px-4 rounded-pill fw-bold" href="register.php">Daftar</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>