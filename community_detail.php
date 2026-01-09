<?php
require_once 'config/database.php';
session_start();

$post_id = isset($_GET['id']) ? $_GET['id'] : 0;
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Handle Like
if (isset($_POST['toggle_like']) && $user_id) {
    $check = $pdo->prepare("SELECT id FROM likes WHERE post_id = ? AND user_id = ?");
    $check->execute([$post_id, $user_id]);
    if ($check->rowCount() > 0) {
        $pdo->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?")->execute([$post_id, $user_id]);
    } else {
        $pdo->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?)")->execute([$post_id, $user_id]);
    }
    header("Location: community_detail.php?id=$post_id");
    exit;
}

// Handle Comment
if (isset($_POST['submit_comment']) && $user_id) {
    $content = trim($_POST['content']);
    if (!empty($content)) {
        $pdo->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)")->execute([$post_id, $user_id, $content]);
        header("Location: community_detail.php?id=$post_id");
        exit;
    }
}

// Fetch Post
$stmt = $pdo->prepare("
    SELECT p.*, u.username, u.role,
    (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count,
    (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count,
    (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = ?) as is_liked
    FROM community_topics p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.id = ?
");
$stmt->execute([$user_id ? $user_id : 0, $post_id]);
$post = $stmt->fetch();

if (!$post) {
    die("Postingan tidak ditemukan.");
}

// Fetch Comments
$stmt_comments = $pdo->prepare("
    SELECT c.*, u.username, u.role 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.post_id = ? 
    ORDER BY c.created_at DESC
");
$stmt_comments->execute([$post_id]);
$comments = $stmt_comments->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - Komunitas MOKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="community.php" class="btn btn-outline-secondary rounded-pill mb-4"><i class="bi bi-arrow-left me-2"></i> Kembali ke Komunitas</a>

            <!-- Post Content -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded-circle d-flex justify-content-center align-items-center me-3 border" style="width: 50px; height: 50px;">
                            <?php echo strtoupper(substr($post['username'], 0, 1)); ?>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($post['username']); ?></h6>
                            <small class="text-muted"><?php echo ucfirst($post['role']); ?> &bull; <?php echo date('d M Y, H:i', strtotime($post['created_at'])); ?></small>
                        </div>
                        <span class="badge bg-light text-dark border ms-auto rounded-pill"><?php echo $post['category']; ?></span>
                    </div>

                    <h3 class="fw-bold mb-3"><?php echo htmlspecialchars($post['title']); ?></h3>
                    <p class="text-secondary lh-lg mb-4"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

                    <hr class="opacity-10 my-4">

                    <div class="d-flex gap-3">
                        <form method="POST">
                            <input type="hidden" name="toggle_like" value="1">
                            <button type="submit" class="btn <?php echo $post['is_liked'] ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-pill px-4" <?php echo !$user_id ? 'disabled' : ''; ?>>
                                <i class="bi <?php echo $post['is_liked'] ? 'bi-heart-fill' : 'bi-heart'; ?> me-2"></i> <?php echo $post['likes_count']; ?> Suka
                            </button>
                        </form>
                        <button class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-chat-dots me-2"></i> <?php echo $post['comments_count']; ?> Komentar
                        </button>
                        <button onclick="sharePost()" class="btn btn-outline-dark rounded-pill ms-auto">
                            <i class="bi bi-share me-2"></i> Share
                        </button>
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <h5 class="fw-bold mb-4">Komentar (<?php echo count($comments); ?>)</h5>

            <?php if ($user_id): ?>
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <textarea name="content" class="form-control border-0 bg-light rounded-3 p-3" rows="3" placeholder="Tulis komentar Anda..." required></textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" name="submit_comment" class="btn btn-primary rounded-pill px-4 fw-bold">Kirim Komentar</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info rounded-4 mb-4">
                    Silakan <a href="login.php" class="fw-bold">Login</a> untuk memberikan komentar.
                </div>
            <?php endif; ?>

            <?php foreach ($comments as $comment): ?>
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex mb-2">
                            <div class="fw-bold me-2"><?php echo htmlspecialchars($comment['username']); ?></div>
                            <small class="text-muted">&bull; <?php echo date('d M Y, H:i', strtotime($comment['created_at'])); ?></small>
                        </div>
                        <p class="mb-0 text-secondary"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

<script>
function sharePost() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo htmlspecialchars($post['title']); ?>',
            text: 'Cek diskusi menarik ini di MOKAS!',
            url: window.location.href
        }).then(() => {
            console.log('Thanks for sharing!');
        }).catch(console.error);
    } else {
        // Fallback for desktop
        navigator.clipboard.writeText(window.location.href);
        alert('Link telah disalin ke clipboard!');
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>