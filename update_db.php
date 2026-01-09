<?php
require_once 'config/database.php';

try {
    $sql = "ALTER TABLE cars 
            ADD COLUMN bpkb_image VARCHAR(255) DEFAULT NULL,
            ADD COLUMN stnk_image VARCHAR(255) DEFAULT NULL";
    
    $pdo->exec($sql);
    echo "Columns bpkb_image and stnk_image added successfully to cars table.";
} catch(PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>
