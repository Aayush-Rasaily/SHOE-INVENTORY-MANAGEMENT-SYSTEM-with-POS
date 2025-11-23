<?php
// Simple migration script to add `category` column if missing and backfill values.
try {
    $db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if column exists
    $has = false;
    $res = $db->query("SHOW COLUMNS FROM products LIKE 'category'");
    if ($res && $res->rowCount() > 0) {
        $has = true;
    }

    if (!$has) {
        echo "Adding category column...\n";
        $db->exec("ALTER TABLE products ADD COLUMN category VARCHAR(100) NULL AFTER barcode");
        echo "Column added. Backfilling existing rows...\n";
        $db->exec("UPDATE products SET category = 'Uncategorized' WHERE category IS NULL OR TRIM(category) = ''");
        echo "Backfill complete.\n";
    } else {
        echo "category column already exists.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Migration finished.\n";
?>