<?php
// Migration: remove `remarks` column from `product_history` if it exists
try {
    $db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if product_history exists
    $tbl = $db->query("SHOW TABLES LIKE 'product_history'");
    if (!$tbl || $tbl->rowCount() === 0) {
        echo "product_history table does not exist; nothing to do.\n";
        exit(0);
    }

    // Check if remarks column exists
    $col = $db->query("SHOW COLUMNS FROM product_history LIKE 'remarks'");
    if ($col && $col->rowCount() > 0) {
        echo "Dropping remarks column...\n";
        $db->exec("ALTER TABLE product_history DROP COLUMN remarks");
        echo "remarks column dropped.\n";
    } else {
        echo "remarks column not present; nothing to do.\n";
    }

} catch (PDOException $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Done.\n";
?>
