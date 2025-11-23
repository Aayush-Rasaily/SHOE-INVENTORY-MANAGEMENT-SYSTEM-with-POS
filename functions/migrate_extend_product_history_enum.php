<?php
// Migration: extend action_type enum to include Product-Update and Product-Delete
try {
    $db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check table exists
    $tbl = $db->query("SHOW TABLES LIKE 'product_history'");
    if (!$tbl || $tbl->rowCount() === 0) {
        echo "product_history table does not exist; cannot alter enum.\n";
        exit(0);
    }

    // Alter enum to include Product-Update and Product-Delete
    $sql = "ALTER TABLE product_history MODIFY action_type ENUM('Stock-In','Stock-Out','POS-Sale','Product-Update','Product-Delete') NOT NULL";
    $db->exec($sql);
    echo "action_type enum extended.\n";
} catch (PDOException $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Done.\n";
?>
