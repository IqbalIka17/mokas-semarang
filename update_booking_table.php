<?php
require_once 'config/database.php';

try {
    // Add verifier_id column to bookings table
    $sql = "ALTER TABLE bookings ADD COLUMN verifier_id INT NULL DEFAULT NULL AFTER user_id";
    $pdo->exec($sql);
    
    // Add Foreign Key
    $sql_fk = "ALTER TABLE bookings ADD CONSTRAINT fk_verifier_booking FOREIGN KEY (verifier_id) REFERENCES users(id) ON DELETE SET NULL";
    $pdo->exec($sql_fk);

    echo "Database updated successfully: verifier_id added.";
} catch (PDOException $e) {
    // If column already exists, it might throw error, which is fine
    echo "Notice: " . $e->getMessage();
}
?>
