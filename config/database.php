<?php
/**
 * Konfigurasi Database
 * --------------------
 * Saat mengupload ke hosting, ubah variabel di bawah ini sesuai dengan
 * detail database yang Anda buat di cPanel/Hosting.
 */

$host = 'localhost';      // Biasanya tetap 'localhost' di hosting
$db_name = 'mokas_db';    // Ganti dengan nama database di hosting (misal: u123456_mokas)
$username = 'root';       // Ganti dengan username database (misal: u123456_admin)
$password = '';           // Ganti dengan password database

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Fallback: Try to connect without dbname (only useful in local development)
    try {
        $pdo = new PDO("mysql:host=$host", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Only try to create DB in local environment
        if ($host == 'localhost' && $username == 'root') {
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
            $pdo->exec("USE `$db_name`");
            
            // Reconnect
            $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } else {
            die("Database connection failed. Please check your config.");
        }
    } catch (PDOException $ex) {
        die("Connection failed: " . $ex->getMessage());
    }
}
?>