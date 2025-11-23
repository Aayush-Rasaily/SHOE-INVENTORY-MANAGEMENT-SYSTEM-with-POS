<?php
header('Content-Type: application/json; charset=utf-8');

// Basic input validation
$code = isset($_GET['code']) ? trim($_GET['code']) : '';
if ($code === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Missing code parameter']);
    exit;
}

try {
    $db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');

    // First try finding by barcode column (if present)
    try {
        $stmt = $db->prepare('SELECT id, product_name, size, qty, price, barcode, created FROM products WHERE barcode = :barcode LIMIT 1');
        $stmt->bindParam(':barcode', $code);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $inner) {
        // If the `barcode` column does not exist, $inner will indicate an SQL error.
        $row = false;
    }

    // If not found by barcode, and the code looks numeric, try lookup by id
    if (!$row) {
        if (is_numeric($code)) {
            $stmt = $db->prepare('SELECT id, product_name, size, qty, price, created, (NULL) AS barcode FROM products WHERE id = :id LIMIT 1');
            $stmt->bindValue(':id', (int)$code, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    if (!$row) {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
        exit;
    }

    // Ensure barcode key exists (may be NULL when table lacks column)
    if (!array_key_exists('barcode', $row) || $row['barcode'] === null) {
        $row['barcode'] = (string)$row['id'];
    }

    // Return product details
    echo json_encode([
        'id' => $row['id'],
        'product_name' => $row['product_name'],
        'size' => $row['size'],
        'qty' => isset($row['qty']) ? $row['qty'] : 0,
        'price' => isset($row['price']) ? $row['price'] : 0,
        'barcode' => $row['barcode'],
        'created' => $row['created'] ?? ''
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}

?>
