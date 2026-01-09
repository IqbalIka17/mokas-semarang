<?php
require_once 'config/database.php';

try {
    // 1. Pastikan ada data booking dummy yang completed
    // Kita ambil satu booking random
    $stmt = $pdo->query("SELECT id, car_id FROM bookings LIMIT 1");
    $booking = $stmt->fetch();

    if ($booking) {
        // Ambil harga mobil
        $stmt_car = $pdo->prepare("SELECT price FROM cars WHERE id = ?");
        $stmt_car->execute([$booking['car_id']]);
        $car = $stmt_car->fetch();
        
        $price = $car['price'];
        $commission = $price * 0.02; // 2%

        // Update status booking jadi completed dan isi komisinya
        $update = $pdo->prepare("UPDATE bookings SET status = 'completed', commission = ? WHERE id = ?");
        $update->execute([$commission, $booking['id']]);
        
        echo "Berhasil update booking ID " . $booking['id'] . " menjadi COMPLETED dengan komisi Rp " . number_format($commission);
    } else {
        echo "Tidak ada data booking untuk di-update. Silakan buat booking dulu.";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
