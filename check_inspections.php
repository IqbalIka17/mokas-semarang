<?php
require_once 'config/database.php';
try {
    $stmt = $pdo->query("DESCRIBE inspections");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch(PDOException $e) {
    echo $e->getMessage();
}
?>