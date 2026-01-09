<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1000;">
    <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none px-2">
        <i class="bi bi-shield-lock-fill text-danger fs-3 me-2"></i>
        <span class="fs-5 fw-bold">MOKAS <span class="text-danger">ADMIN</span></span>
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
            <a href="users.php" class="nav-link text-white <?php echo $current_page == 'users.php' ? 'active bg-danger' : ''; ?>">
                <i class="bi bi-people-fill me-2"></i>
                Pengguna
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="transactions.php" class="nav-link text-white <?php echo $current_page == 'transactions.php' ? 'active bg-danger' : ''; ?>">
                <i class="bi bi-cash-coin me-2"></i>
                Transaksi & Komisi
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="cars.php" class="nav-link text-white <?php echo $current_page == 'cars.php' ? 'active bg-danger' : ''; ?>">
                <i class="bi bi-car-front-fill me-2"></i>
                Daftar Mobil
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="subscriptions.php" class="nav-link text-white <?php echo $current_page == 'subscriptions.php' ? 'active bg-danger' : ''; ?>">
                <i class="bi bi-cash-stack me-2"></i>
                Langganan
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="messages.php" class="nav-link text-white <?php echo $current_page == 'messages.php' ? 'active bg-danger' : ''; ?>">
                <i class="bi bi-chat-square-text-fill me-2"></i>
                Kotak Pesan
            </a>
        </li>
    </ul>
    <hr>
    
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle p-2 rounded hover-bg-secondary" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="bg-gradient bg-danger rounded-circle d-flex justify-content-center align-items-center text-white border border-2 border-light me-2" style="width: 32px; height: 32px;">
                <?php echo isset($_SESSION['username']) ? strtoupper(substr($_SESSION['username'], 0, 1)) : 'A'; ?>
            </div>
            <div>
                <strong class="d-block small"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin'; ?></strong>
                <span class="text-white-50" style="font-size: 11px;">Administrator</span>
            </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="../index.php" target="_blank">Lihat Website</a></li>
            <li><a class="dropdown-item" href="profile.php">Profil</a></li>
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