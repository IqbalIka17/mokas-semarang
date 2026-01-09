<?php
require_once 'config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $car_id = $_POST['car_id'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $message = trim($_POST['message']);

    // Basic Validation
    if (empty($booking_date) || empty($booking_time)) {
        // In a real app, handle error properly (redirect with error msg)
        echo "<script>alert('Tanggal dan Jam harus diisi!'); window.history.back();</script>";
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, car_id, booking_date, booking_time, message) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$user_id, $car_id, $booking_date, $booking_time, $message])) {
            // Success
            echo "<script>
                alert('Permintaan booking berhasil dikirim! Penjual akan segera menghubungi Anda.');
                window.location.href = 'detail.php?id=" . $car_id . "';
            </script>";
        } else {
            echo "<script>alert('Gagal mengirim booking. Silakan coba lagi.'); window.history.back();</script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: index.php");
    exit;
}
?>
