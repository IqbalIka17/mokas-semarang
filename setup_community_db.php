<?php
require_once 'config/database.php';

try {
    // 1. Table Community Topics
    $sql_topics = "CREATE TABLE IF NOT EXISTS community_topics (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        category ENUM('Diskusi Umum', 'Tips & Perawatan', 'Saran Pembelian', 'Event & Kopdar', 'Review') DEFAULT 'Diskusi Umum',
        views INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql_topics);
    echo "Table 'community_topics' created successfully.<br>";

    // 2. Table Community Comments
    $sql_comments = "CREATE TABLE IF NOT EXISTS community_comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        topic_id INT NOT NULL,
        user_id INT NOT NULL,
        content TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (topic_id) REFERENCES community_topics(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql_comments);
    echo "Table 'community_comments' created successfully.<br>";

    // 3. Table Community Likes
    $sql_likes = "CREATE TABLE IF NOT EXISTS community_likes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        topic_id INT NOT NULL,
        user_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_like (topic_id, user_id),
        FOREIGN KEY (topic_id) REFERENCES community_topics(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql_likes);
    echo "Table 'community_likes' created successfully.<br>";

    // 4. Seed Dummy Data (If empty)
    $stmt = $pdo->query("SELECT COUNT(*) FROM community_topics");
    if ($stmt->fetchColumn() == 0) {
        // Get a valid user ID
        $user_stmt = $pdo->query("SELECT id FROM users LIMIT 1");
        $user_id = $user_stmt->fetchColumn();

        if ($user_id) {
            $topics = [
                [
                    'title' => 'Rekomendasi mobil keluarga budget 100-150 juta, mending apa?',
                    'content' => 'Halo gan, saya lagi cari mobil buat keluarga kecil (anak 2). Budget mentok di 150jt. Pengennya yang irit bbm dan perawatannya gampang. Ada saran mending ambil Avanza tahun tua atau Calya baru ya?',
                    'category' => 'Saran Pembelian',
                    'views' => 120
                ],
                [
                    'title' => 'Cara Mudah Cek Kaki-kaki Mobil Bekas Sendiri',
                    'content' => 'Sering banget dapet pasien mobil bekas yang luarnya mulus tapi kaki-kakinya ancur. Ini tips simpel buat ngecek tanpa harus ke bengkel: 1. Cek karet bushing... 2. Goyangkan roda...',
                    'category' => 'Tips & Perawatan',
                    'views' => 450
                ],
                [
                    'title' => 'Review Jujur Wuling Air EV Long Range setelah 6 bulan',
                    'content' => 'Setelah pemakaian harian rute Jakarta-Bekasi, ini plus minus yang saya rasakan. Soal baterai ternyata cukup awet...',
                    'category' => 'Review',
                    'views' => 85
                ]
            ];

            $insert_topic = $pdo->prepare("INSERT INTO community_topics (user_id, title, content, category, views) VALUES (?, ?, ?, ?, ?)");
            $insert_comment = $pdo->prepare("INSERT INTO community_comments (topic_id, user_id, content) VALUES (?, ?, ?)");
            $insert_like = $pdo->prepare("INSERT INTO community_likes (topic_id, user_id) VALUES (?, ?)");

            foreach ($topics as $topic) {
                $insert_topic->execute([$user_id, $topic['title'], $topic['content'], $topic['category'], $topic['views']]);
                $topic_id = $pdo->lastInsertId();

                // Add dummy comments
                $insert_comment->execute([$topic_id, $user_id, "Wah informatif sekali gan!"]);
                $insert_comment->execute([$topic_id, $user_id, "Izin nyimak, kebetulan lagi cari juga."]);

                // Add dummy likes
                try {
                    $insert_like->execute([$topic_id, $user_id]);
                } catch (Exception $e) {}
            }
            echo "Dummy data inserted.<br>";
        } else {
            echo "No users found to seed data. Please register a user first.<br>";
        }
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
