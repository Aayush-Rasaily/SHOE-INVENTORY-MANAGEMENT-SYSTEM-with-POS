<?php

// Get the product ID from the form
$product_id = $_POST['product_id'];

// Connect to the database
$db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');

// Start session to capture user performing delete (if available)
if (session_status() === PHP_SESSION_NONE) session_start();

// Fetch current product info for history
$p = $db->prepare('SELECT product_name, size, qty, barcode FROM products WHERE id = :id');
$p->bindParam(':id', $product_id);
$p->execute();
$prod = $p->fetch(PDO::FETCH_ASSOC);
$product_name = $prod['product_name'] ?? '';
$size = $prod['size'] ?? '';
$current_qty = isset($prod['qty']) ? (int)$prod['qty'] : 0;
$barcode = $prod['barcode'] ?? '';

// Perform deletions inside a transaction to respect foreign keys and maintain consistency
try {
    $db->beginTransaction();

    // Remove any legacy cart/history rows that reference this product (to avoid FK constraint)
    $delHistory = $db->prepare('DELETE FROM history WHERE product_id = :product_id');
    $delHistory->bindParam(':product_id', $product_id);
    $delHistory->execute();

    // Remove inventory rows referencing this product
    $delInv = $db->prepare('DELETE FROM inventory WHERE product_code = :product_id');
    $delInv->bindParam(':product_id', $product_id);
    $delInv->execute();

    // Insert a delete record into product_history (if table exists and enum updated)
    $t = $db->query("SHOW TABLES LIKE 'product_history'");
    if ($t && $t->rowCount() > 0) {
        $ph = $db->prepare('INSERT INTO product_history (product_id, product_name, barcode, size, qty_changed, previous_qty, updated_qty, action_type, done_by, created_at) VALUES (:product_id, :product_name, :barcode, :size, :qty_changed, :previous_qty, :updated_qty, :action_type, :done_by, NOW())');
        $action = 'Product-Delete';
        $done_by = isset($_SESSION['username']) ? $_SESSION['username'] : null;
        $qty_changed = 0;
        $previous_qty = $current_qty;
        $updated_qty = 0;

        $ph->bindParam(':product_id', $product_id);
        $ph->bindParam(':product_name', $product_name);
        $ph->bindParam(':barcode', $barcode);
        $ph->bindParam(':size', $size);
        $ph->bindParam(':qty_changed', $qty_changed);
        $ph->bindParam(':previous_qty', $previous_qty);
        $ph->bindParam(':updated_qty', $updated_qty);
        $ph->bindParam(':action_type', $action);
        $ph->bindParam(':done_by', $done_by);
        $ph->execute();
    }

    // Finally delete the product
    $sql = 'DELETE FROM products WHERE id = :product_id';
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':product_id', $product_id);
    $stmt->execute();

    $db->commit();
} catch (Exception $e) {
    // Rollback on any error and report
    try { $db->rollBack(); } catch (Exception $_) {}
    echo 'An error occurred while removing product: ' . htmlspecialchars($e->getMessage());
    exit;
}

// Check if the product was deleted successfully
if ($stmt->rowCount() > 0) {
    header('Location: ../inventory.php');
} else {
    echo 'An error occurred.';
}

?>