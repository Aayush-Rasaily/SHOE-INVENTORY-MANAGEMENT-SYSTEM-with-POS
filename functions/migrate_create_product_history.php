<?php
// Migration: create `product_history` table (safe, non-conflicting name)
try {
    $db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "CREATE TABLE IF NOT EXISTS product_history (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        product_name VARCHAR(100) NOT NULL,
        barcode VARCHAR(50) DEFAULT NULL,
        size VARCHAR(10) DEFAULT NULL,
        qty_changed INT NOT NULL,
        previous_qty INT NOT NULL,
        updated_qty INT NOT NULL,
        action_type ENUM('Stock-In','Stock-Out','POS-Sale') NOT NULL,
        done_by VARCHAR(100) DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $db->exec($sql);
    echo "product_history table created or already exists.\n";
} catch (PDOException $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Done.\n";
?>
