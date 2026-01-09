<?php
require_once 'config/database.php';

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'status'");
    $col = $stmt->fetch(PDO::FETCH_ASSOC);
    print_r($col);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
