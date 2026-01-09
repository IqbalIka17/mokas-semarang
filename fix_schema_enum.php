<?php
require_once 'config/database.php';

try {
    // Ubah kolom status untuk menambahkan 'completed'
    $sql = "ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'confirmed', 'rejected', 'cancelled', 'completed') DEFAULT 'pending'";
    $pdo->exec($sql);
    echo "Schema Updated: 'completed' added to ENUM status.<br>";
    
    // Sekarang jalankan update data lagi
    $pdo->exec("UPDATE bookings SET status = 'completed' WHERE id = 1");
    echo "Data Updated: Booking ID 1 set to 'completed'.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
