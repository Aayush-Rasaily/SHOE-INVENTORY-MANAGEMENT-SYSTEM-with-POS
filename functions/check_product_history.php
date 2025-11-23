<?php
// Simple checker: prints columns and last 5 rows of product_history
try {
    $db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Checking product_history schema...\n\n";
    $cols = $db->query("SHOW COLUMNS FROM product_history");
    $all = $cols->fetchAll(PDO::FETCH_ASSOC);
    if (!$all) {
        echo "product_history table not found or empty.\n";
        exit(0);
    }
    echo "COLUMNS:\n";
    foreach ($all as $c) {
        echo sprintf("%s\t%s\n", $c['Field'], $c['Type']);
    }

    echo "\nLatest rows (up to 5):\n";
    $rows = $db->query('SELECT * FROM product_history ORDER BY created_at DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
    print_r($rows);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nCheck complete.\n";

?>
