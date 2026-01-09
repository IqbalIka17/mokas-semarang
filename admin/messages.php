<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: messages.php");
    exit;
}

// Fetch Messages
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kotak Pesan - Admin MOKAS</title>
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
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Kotak Pesan</h2>
                    <p class="text-muted mb-0">Pesan masuk dari formulir kontak website.</p>
                </div>
            </div>

            <!-- Messages List -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <?php if(count($messages) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach($messages as $msg): ?>
                                <div class="list-group-item p-4 border-bottom">
                                    <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                                        <h5 class="mb-1 fw-bold"><?php echo htmlspecialchars($msg['subject']); ?></h5>
                                        <small class="text-muted"><?php echo date('d M Y H:i', strtotime($msg['created_at'])); ?></small>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-light rounded-circle p-2 me-2 text-secondary">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div class="small">
                                            <span class="fw-bold d-block"><?php echo htmlspecialchars($msg['name']); ?></span>
                                            <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="text-decoration-none text-muted"><?php echo htmlspecialchars($msg['email']); ?></a>
                                        </div>
                                    </div>
                                    <p class="mb-3 text-secondary bg-light p-3 rounded-3">
                                        <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                    </p>
                                    <div class="d-flex gap-2">
                                        <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo urlencode($msg['subject']); ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                                            <i class="bi bi-reply-fill me-1"></i> Balas
                                        </a>
                                        <a href="?delete=<?php echo $msg['id']; ?>" onclick="return confirm('Hapus pesan ini?')" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted display-4 mb-3 opacity-25"></i>
                            <h5 class="fw-bold text-muted">Kotak Pesan Kosong</h5>
                            <p class="text-muted small">Belum ada pesan baru yang masuk.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>