<?php
require_once 'config/database.php';

try {
    // 1. Cek apakah ada booking
    $stmt = $pdo->query("SELECT id FROM bookings LIMIT 1");
    $booking = $stmt->fetch();

    if (!$booking) {
        echo "Data booking kosong. Membuat data dummy...<br>";
        
        // Buat User Dummy (Buyer)
        $pdo->exec("INSERT INTO users (username, email, password, role, phone) VALUES ('BuyerDummy', 'buyer@test.com', '12345', 'buyer', '08123456789') ON DUPLICATE KEY UPDATE id=id");
        $buyer_id = $pdo->lastInsertId() ?: 5; // Fallback ID

        // Buat User Dummy (Seller)
        $pdo->exec("INSERT INTO users (username, email, password, role, phone) VALUES ('SellerDummy', 'seller@test.com', '12345', 'seller', '08987654321') ON DUPLICATE KEY UPDATE id=id");
        $seller_id = $pdo->lastInsertId() ?: 4; // Fallback ID

        // Buat Mobil Dummy
        $pdo->exec("INSERT INTO cars (user_id, brand, model, year, price, status) VALUES ($seller_id, 'Toyota', 'Avanza Dummy', 2020, 150000000, 'sold')");
        $car_id = $pdo->lastInsertId();

        // Buat Booking Dummy COMPLETED
        $pdo->exec("INSERT INTO bookings (user_id, car_id, booking_date, booking_time, status, commission, verifier_id) VALUES ($buyer_id, $car_id, CURDATE(), '10:00', 'completed', 3000000, $seller_id)"); // Pakai seller_id sbg verifier dummy sementara
        
        echo "Data Dummy Berhasil Dibuat!<br>";
    } else {
        // Update data yg ada
        $pdo->exec("UPDATE bookings SET status = 'completed', commission = 5000000 WHERE id = " . $booking['id']);
        echo "Data Booking ID " . $booking['id'] . " berhasil dipaksa menjadi COMPLETED.<br>";
    }
    
    echo "<a href='admin/transactions.php'>Buka Halaman Admin</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
