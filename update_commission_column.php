<?php
require_once 'config/database.php';

try {
    // Add commission column to bookings table
    $sql = "ALTER TABLE bookings ADD COLUMN commission DECIMAL(15,2) DEFAULT 0 AFTER status";
    $pdo->exec($sql);
    echo "Database updated: commission column added.";
} catch (PDOException $e) {
    echo "Notice: " . $e->getMessage();
}
?>
