<?php
require_once 'config/database.php';

try {
    $sql = file_get_contents('database.sql');
    $pdo->exec($sql);
    echo "Database and tables created successfully.<br>";

    // Seed Admin User
    $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@mokas.com']);
    
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin', 'admin@mokas.com', $adminPass, 'admin']);
        echo "Admin user created (admin@mokas.com / admin123).<br>";
    }

    // Seed Verifier User
    $verifierPass = password_hash('verifier123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['verifier@mokas.com']);
    
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Verifier 1', 'verifier@mokas.com', $verifierPass, 'verifier']);
        echo "Verifier user created (verifier@mokas.com / verifier123).<br>";
    }
    
    // Seed Demo Seller
    $sellerPass = password_hash('seller123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['seller@mokas.com']);
    
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Budi Motor', 'seller@mokas.com', $sellerPass, 'seller', '08123456789', 'Jl. Pandanaran No. 1, Semarang']);
        echo "Seller user created (seller@mokas.com / seller123).<br>";
    }

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
