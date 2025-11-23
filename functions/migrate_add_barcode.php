<?php
// Migration script: add `barcode` column to `products` and backfill values.
// Run from command line: php migrate_add_barcode.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    $db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if column exists
    $colStmt = $db->prepare("SHOW COLUMNS FROM products LIKE 'barcode'");
    $colStmt->execute();
    $col = $colStmt->fetch(PDO::FETCH_ASSOC);

    if (!$col) {
        echo "Adding 'barcode' column to products...\n";
        $db->exec("ALTER TABLE products ADD COLUMN barcode VARCHAR(50) NULL AFTER price");
        echo "Column added.\n";
    } else {
        echo "Column 'barcode' already exists.\n";
    }

    // Backfill missing barcodes
    $select = $db->query("SELECT id, barcode FROM products");
    $rows = $select->fetchAll(PDO::FETCH_ASSOC);
    $updated = 0;

    foreach ($rows as $r) {
        $id = (int)$r['id'];
        $existing = isset($r['barcode']) ? trim($r['barcode']) : '';
        if ($existing === '') {
            // Generate a unique 6-digit barcode
            $tries = 0;
            do {
                $code = (string) rand(100000, 999999);
                $check = $db->prepare('SELECT COUNT(*) FROM products WHERE barcode = :code');
                $check->bindParam(':code', $code);
                $check->execute();
                $count = $check->fetchColumn();
                $tries++;
            } while ($count > 0 && $tries < 10);

            if ($count > 0) {
                // As a last resort use id-prefixed code
                $code = 'P' . str_pad($id, 5, '0', STR_PAD_LEFT);
            }

            $up = $db->prepare('UPDATE products SET barcode = :code WHERE id = :id');
            $up->bindParam(':code', $code);
            $up->bindParam(':id', $id, PDO::PARAM_INT);
            $up->execute();
            $updated++;
        }
    }

    echo "Backfilled barcodes for $updated products.\n";

    // Attempt to add unique index (optional) — wrapped in try so it won't break if duplicates exist
    try {
        $db->exec('ALTER TABLE products ADD UNIQUE INDEX ux_products_barcode (barcode)');
        echo "Added unique index on barcode.\n";
    } catch (Exception $e) {
        echo "Could not add unique index (possible duplicates). You can add it manually after verifying barcodes.\n";
    }

    echo "Migration complete. Refresh the inventory page to see barcodes.\n";

} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}

?>
