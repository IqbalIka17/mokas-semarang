<?php
require_once 'config/database.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($content)) {
        $error = "Judul dan Isi konten wajib diisi!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO community_topics (user_id, title, category, content) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $title, $category, $content])) {
                $success = "Topik berhasil dibuat! Mengalihkan...";
                header("refresh:2;url=community.php");
            } else {
                $error = "Gagal membuat topik. Silakan coba lagi.";
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-danger text-white p-4 rounded-top-4">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i> Buat Topik Diskusi Baru</h4>
                    <p class="mb-0 text-white-50">Bagikan pertanyaan atau pengalamanmu kepada komunitas.</p>
                </div>
                <div class="card-body p-4">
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
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Judul Topik</label>
                            <input type="text" class="form-control form-control-lg" id="title" name="title" placeholder="Contoh: Bagaimana cara merawat cat mobil agar awet?" required>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-bold">Kategori</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="Diskusi Umum">Diskusi Umum</option>
                                <option value="Tips & Perawatan">Tips & Perawatan</option>
                                <option value="Saran Pembelian">Saran Pembelian</option>
                                <option value="Event & Kopdar">Event & Kopdar</option>
                                <option value="Review">Review</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="content" class="form-label fw-bold">Isi Konten</label>
                            <textarea class="form-control" id="content" name="content" rows="8" placeholder="Tulis detail pertanyaan atau ceritamu di sini..." required></textarea>
                            <div class="form-text">Gunakan bahasa yang sopan dan jelas agar mudah dipahami anggota lain.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="community.php" class="btn btn-light rounded-pill px-4 fw-bold">Batal</a>
                            <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold">
                                <i class="bi bi-send-fill me-2"></i> Posting
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
