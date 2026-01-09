<?php
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// --- Backend Logic ---

// 1. Fetch Stats
$stats = [
    'members' => 0,
    'topics' => 0,
    'solutions' => 0
];
try {
    $stats['members'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $stats['topics'] = $pdo->query("SELECT COUNT(*) FROM community_topics")->fetchColumn();
    $stats['solutions'] = $pdo->query("SELECT COUNT(*) FROM community_comments")->fetchColumn(); // Using comments as solutions for now
} catch (PDOException $e) {
    // Handle error quietly
}

// 2. Fetch Topics (Feed)
$topics = [];
try {
    $sql = "SELECT t.*, u.username, u.role, 
            (SELECT COUNT(*) FROM comments c WHERE c.post_id = t.id) as comment_count,
            (SELECT COUNT(*) FROM likes l WHERE l.post_id = t.id) as like_count
            FROM community_topics t
            JOIN users u ON t.user_id = u.id
            ORDER BY t.created_at DESC
            LIMIT 10";
    $topics = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    // If table doesn't exist yet or other error
    $topics = [];
}

// 3. Fetch Top Contributors
$contributors = [];
try {
    $sql = "SELECT u.username, u.role, COUNT(t.id) as topic_count
            FROM users u
            JOIN community_topics t ON u.id = t.user_id
            GROUP BY u.id
            ORDER BY topic_count DESC
            LIMIT 5";
    $contributors = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    $contributors = [];
}

// 4. Fetch Category Counts
$categories = [
    'Diskusi Umum' => 0,
    'Tips & Perawatan' => 0,
    'Saran Pembelian' => 0,
    'Event & Kopdar' => 0,
    'Review' => 0
];
try {
    $sql = "SELECT category, COUNT(*) as count FROM community_topics GROUP BY category";
    $stmt = $pdo->query($sql);
    while ($row = $stmt->fetch()) {
        $categories[$row['category']] = $row['count'];
    }
} catch (PDOException $e) {}

// Helper function for time elapsed
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    // Calculate weeks manually since DateInterval doesn't support 'w' property directly safely
    $weeks = floor($diff->d / 7);
    $days = $diff->d - ($weeks * 7);

    $string = array(
        'y' => 'tahun',
        'm' => 'bulan',
        'w' => 'minggu',
        'd' => 'hari',
        'h' => 'jam',
        'i' => 'menit',
        's' => 'detik',
    );
    
    // Custom mapping for values
    $values = array(
        'y' => $diff->y,
        'm' => $diff->m,
        'w' => $weeks,
        'd' => $days,
        'h' => $diff->h,
        'i' => $diff->i,
        's' => $diff->s,
    );

    foreach ($string as $k => &$v) {
        if ($values[$k]) {
            $v = $values[$k] . ' ' . $v;
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' yang lalu' : 'baru saja';
}
?>

<!-- Hero Section -->
<div class="position-relative overflow-hidden py-5" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d3436 100%);">
    <div class="container position-relative z-1">
        <div class="row align-items-center">
            <div class="col-lg-6 text-white">
                <span class="badge bg-gradient bg-danger mb-3 px-3 py-2 rounded-pill shadow-sm">MOKAS COMMUNITY</span>
                <h1 class="display-4 fw-bold mb-3" style="letter-spacing: -1px;">Tempat Ngumpul <span class="text-danger">Pecinta Otomotif</span></h1>
                <p class="lead mb-4 text-white-50">Bergabunglah dalam diskusi, bagikan pengalaman, dan temukan tips terbaik seputar dunia mobil bekas.</p>
                <div class="d-flex gap-3">
                    <a href="community_create.php" class="btn btn-danger btn-lg rounded-pill px-4 fw-bold shadow-lg transform-hover"><i class="bi bi-pencil-square me-2"></i>Mulai Diskusi</a>
                    <button class="btn btn-outline-light btn-lg rounded-pill px-4 fw-bold transform-hover">Jelajahi Topik</button>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-end position-relative">
                <div class="position-absolute top-50 start-50 translate-middle bg-danger rounded-circle opacity-25" style="width: 300px; height: 300px; filter: blur(80px);"></div>
                <!-- Image Removed as requested -->
            </div>
        </div>
    </div>
    <!-- Background Abstract Shapes -->
    <div class="position-absolute top-0 end-0 opacity-10">
        <svg width="400" height="400" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path fill="#FF0066" d="M44.7,-76.4C58.9,-69.2,71.8,-59.1,81.6,-46.6C91.4,-34.1,98.1,-19.2,95.8,-4.9C93.5,9.3,82.2,22.9,71,34.3C59.8,45.7,48.7,54.9,37,62.3C25.3,69.7,13,75.3,-0.7,76.5C-14.4,77.7,-27.4,74.5,-39.3,67.6C-51.2,60.7,-62,50.1,-69.6,37.6C-77.2,25.1,-81.6,10.7,-80.4,-3.2C-79.2,-17.1,-72.4,-30.5,-63.1,-41.8C-53.8,-53.1,-42,-62.3,-29.6,-70.7C-17.2,-79.1,-4.2,-86.7,10.3,-84.9C24.8,-83.1,44.7,-76.4,44.7,-76.4Z" transform="translate(100 100)" />
        </svg>
    </div>
</div>

<div class="container mt-n5 position-relative z-2">
    <!-- Stats Cards -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4 h-100 overflow-hidden card-stat">
                <div class="card-body d-flex align-items-center p-4 position-relative">
                    <div class="bg-gradient bg-danger p-3 rounded-4 text-white me-3 shadow-sm position-relative z-1">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <div class="position-relative z-1">
                        <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($stats['members']); ?></h3>
                        <p class="text-muted mb-0 small fw-bold text-uppercase ls-1">Anggota Komunitas</p>
                    </div>
                    <i class="bi bi-people position-absolute end-0 bottom-0 display-1 text-danger opacity-10 mb-n3 me-n3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4 h-100 overflow-hidden card-stat">
                <div class="card-body d-flex align-items-center p-4 position-relative">
                    <div class="bg-gradient bg-primary p-3 rounded-4 text-white me-3 shadow-sm position-relative z-1">
                        <i class="bi bi-chat-dots-fill fs-3"></i>
                    </div>
                    <div class="position-relative z-1">
                        <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($stats['topics']); ?></h3>
                        <p class="text-muted mb-0 small fw-bold text-uppercase ls-1">Topik Diskusi</p>
                    </div>
                    <i class="bi bi-chat-dots position-absolute end-0 bottom-0 display-1 text-primary opacity-10 mb-n3 me-n3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4 h-100 overflow-hidden card-stat">
                <div class="card-body d-flex align-items-center p-4 position-relative">
                    <div class="bg-gradient bg-success p-3 rounded-4 text-white me-3 shadow-sm position-relative z-1">
                        <i class="bi bi-check-circle-fill fs-3"></i>
                    </div>
                    <div class="position-relative z-1">
                        <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($stats['solutions']); ?></h3>
                        <p class="text-muted mb-0 small fw-bold text-uppercase ls-1">Solusi Terverifikasi</p>
                    </div>
                    <i class="bi bi-check-circle position-absolute end-0 bottom-0 display-1 text-success opacity-10 mb-n3 me-n3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Content (Feed) -->
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0"><i class="bi bi-fire text-danger me-2"></i>Sedang Hangat</h4>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                        Terbaru
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                        <li><a class="dropdown-item" href="#">Terbaru</a></li>
                        <li><a class="dropdown-item" href="#">Terpopuler</a></li>
                        <li><a class="dropdown-item" href="#">Belum Dijawab</a></li>
                    </ul>
                </div>
            </div>

            <?php if(count($topics) > 0): ?>
                <?php foreach($topics as $topic): ?>
                    <!-- Discussion Card -->
                    <div class="card border-0 shadow-sm rounded-4 mb-3 card-hover">
                        <div class="card-body p-4">
                            <div class="d-flex mb-3">
                                <div class="bg-secondary rounded-circle d-flex justify-content-center align-items-center text-white me-3" style="width: 50px; height: 50px; font-size: 20px;">
                                    <?php echo strtoupper(substr($topic['username'], 0, 1)); ?>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">
                                        <?php echo htmlspecialchars($topic['username']); ?>
                                        <?php if($topic['role'] == 'admin' || $topic['role'] == 'verifier'): ?>
                                            <i class="bi bi-patch-check-fill text-primary" title="Verified Staff"></i>
                                        <?php endif; ?>
                                    </h6>
                                    <small class="text-muted"><?php echo ucfirst($topic['role']); ?> &bull; <?php echo time_elapsed_string($topic['created_at']); ?></small>
                                </div>
                                <span class="badge bg-light text-dark border ms-auto h-50 rounded-pill px-3"><?php echo $topic['category']; ?></span>
                            </div>
                            <a href="community_detail.php?id=<?php echo $topic['id']; ?>" class="text-decoration-none text-dark">
                                <h5 class="fw-bold"><?php echo htmlspecialchars($topic['title']); ?></h5>
                            </a>
                            <p class="text-muted mt-2 text-truncate-3"><?php echo nl2br(htmlspecialchars(substr($topic['content'], 0, 200))) . (strlen($topic['content']) > 200 ? '...' : ''); ?></p>
                            
                            <div class="d-flex align-items-center gap-3 border-top pt-3">
                                <a href="community_detail.php?id=<?php echo $topic['id']; ?>" class="btn btn-light rounded-pill text-danger px-3 text-decoration-none"><i class="bi bi-heart me-1"></i> <?php echo $topic['like_count']; ?> Suka</a>
                                <a href="community_detail.php?id=<?php echo $topic['id']; ?>" class="btn btn-light rounded-pill text-muted px-3 text-decoration-none"><i class="bi bi-chat me-1"></i> <?php echo $topic['comment_count']; ?> Komentar</a>
                                <button onclick="shareLink('community_detail.php?id=<?php echo $topic['id']; ?>')" class="btn btn-light rounded-pill text-muted px-3 ms-auto"><i class="bi bi-share"></i></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <p class="text-muted">Belum ada topik diskusi. Jadilah yang pertama memulai!</p>
                </div>
            <?php endif; ?>

            <div class="text-center mt-4 mb-5">
                <button class="btn btn-outline-dark rounded-pill px-5 py-2 fw-bold">Muat Lebih Banyak</button>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Categories Widget -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 rounded-top-4 border-bottom">
                    <h6 class="fw-bold mb-0">Kategori Populer</h6>
                </div>
                <div class="list-group list-group-flush">
                    <?php 
                    $icons = [
                        'Diskusi Umum' => 'chat-text text-primary',
                        'Tips & Perawatan' => 'wrench-adjustable text-danger',
                        'Saran Pembelian' => 'cart-check text-success',
                        'Event & Kopdar' => 'megaphone text-warning',
                        'Review' => 'star-half text-info'
                    ];
                    foreach($categories as $cat => $count): 
                    ?>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-4 py-3">
                            <div><i class="bi bi-<?php echo $icons[$cat] ?? 'circle'; ?> me-2"></i> <?php echo $cat; ?></div>
                            <span class="badge bg-light text-dark rounded-pill"><?php echo $count; ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Top Contributors -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 rounded-top-4 border-bottom">
                    <h6 class="fw-bold mb-0">Top Kontributor</h6>
                </div>
                <div class="card-body px-0">
                    <?php $rank = 1; foreach($contributors as $contributor): ?>
                        <div class="px-4 py-2 d-flex align-items-center mb-2">
                            <span class="fw-bold text-muted me-3"><?php echo $rank++; ?></span>
                            <div class="bg-light rounded-circle d-flex justify-content-center align-items-center text-secondary me-3" style="width: 40px; height: 40px;">
                                <?php echo strtoupper(substr($contributor['username'], 0, 1)); ?>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold small"><?php echo htmlspecialchars($contributor['username']); ?></h6>
                                <small class="text-success"><i class="bi bi-arrow-up-short"></i> <?php echo $contributor['topic_count']; ?> Topik</small>
                            </div>
                            <?php if($rank == 2): // Since rank incremented ?>
                                <i class="bi bi-trophy-fill text-warning"></i>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Join Banner -->
            <div class="card border-0 shadow-sm rounded-4 bg-gradient bg-danger text-white overflow-hidden position-relative">
                <div class="card-body p-4 text-center position-relative z-1">
                    <h5 class="fw-bold mb-2">Punya Pertanyaan?</h5>
                    <p class="small text-white-50 mb-3">Tanyakan pada ahli dan komunitas kami. Gratis!</p>
                    <a href="community_create.php" class="btn btn-light text-danger fw-bold rounded-pill w-100">Buat Topik Baru</a>
                </div>
                <i class="bi bi-question-circle-fill text-white opacity-25" style="font-size: 8rem; position: absolute; right: -20px; bottom: -30px;"></i>
            </div>
        </div>
    </div>
</div>

<script>
function shareLink(url) {
    const fullUrl = window.location.origin + window.location.pathname.replace('community.php', '') + url;
    if (navigator.share) {
        navigator.share({
            title: 'Komunitas MOKAS',
            text: 'Cek diskusi menarik ini!',
            url: fullUrl
        });
    } else {
        navigator.clipboard.writeText(fullUrl);
        alert('Link telah disalin ke clipboard!');
    }
}
</script>

<style>
.card-hover {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card-hover:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.08) !important;
}
.mt-n5 {
    margin-top: -3rem;
}
.text-truncate-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<?php include 'includes/footer.php'; ?>
