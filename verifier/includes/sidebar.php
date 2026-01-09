<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1000;">
    <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none px-2">
        <i class="bi bi-patch-check-fill text-danger fs-3 me-2"></i>
        <span class="fs-5 fw-bold">MOKAS <span class="text-danger">VERIFIER</span></span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-1">
            <a href="dashboard.php" class="nav-link text-white <?php echo $current_page == 'dashboard.php' ? 'active bg-danger' : ''; ?>" aria-current="page">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="history.php" class="nav-link text-white <?php echo $current_page == 'history.php' ? 'active bg-danger' : ''; ?>">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Inspeksi
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="transactions.php" class="nav-link text-white <?php echo $current_page == 'transactions.php' ? 'active bg-danger' : ''; ?>">
                <i class="bi bi-calendar-check me-2"></i>
                Jadwal Transaksi
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="transaction_history.php" class="nav-link text-white <?php echo $current_page == 'transaction_history.php' ? 'active bg-danger' : ''; ?>">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Transaksi
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="profile.php" class="nav-link text-white <?php echo $current_page == 'profile.php' ? 'active bg-danger' : ''; ?>">
                <i class="bi bi-person-circle me-2"></i>
                Profil Saya
            </a>
        </li>
    </ul>
    <hr>
    
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle p-2 rounded hover-bg-secondary" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="bg-gradient bg-secondary rounded-circle d-flex justify-content-center align-items-center text-white border border-2 border-light me-2" style="width: 32px; height: 32px;">
                <?php echo isset($_SESSION['username']) ? strtoupper(substr($_SESSION['username'], 0, 1)) : 'V'; ?>
            </div>
            <div>
                <strong class="d-block small"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Verifier'; ?></strong>
                <span class="text-white-50" style="font-size: 11px;">Staff Inspeksi</span>
            </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="../index.php" target="_blank">Lihat Website</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="../logout.php">Sign out</a></li>
        </ul>
    </div>
</div>

<style>
    .nav-pills .nav-link {
        border-radius: 8px;
        transition: all 0.2s;
        font-weight: 500;
    }
    .nav-pills .nav-link:hover:not(.active) {
        background-color: rgba(255,255,255,0.1);
        transform: translateX(5px);
    }
    .nav-pills .nav-link.active {
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
    }
    .hover-bg-secondary:hover {
        background-color: rgba(255,255,255,0.1);
    }
</style>