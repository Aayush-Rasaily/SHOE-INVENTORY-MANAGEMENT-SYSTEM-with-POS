<?php
session_start();
// Get the product ID from the POST request
$product_id = $_POST['product_id'];
$id = $_SESSION['id'];

// Get the quantity from the POST request
$qty = $_POST['qty'];

// Connect to the database
$db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');

// Get the current quantity of the product
$sql = "SELECT qty FROM products WHERE id = :product_id";
$stmt = $db->prepare($sql);
$stmt->bindParam(':product_id', $product_id);
$stmt->execute();
$row = $stmt->fetch();
$current_qty = $row['qty'];

// Update the quantity of the product
$new_qty = $current_qty - $qty;
$sql = "UPDATE products SET qty = :new_qty WHERE id = :product_id";
$stmt = $db->prepare($sql);
$stmt->bindParam(':new_qty', $new_qty);
$stmt->bindParam(':product_id', $product_id);
$stmt->execute();

// Insert the stock in to the inventory table
$stmt = $db->prepare('INSERT INTO inventory (user_id, product_code, stock_out, created) VALUES (:user_id, :product_code, :stock_out, NOW())');
$stmt->bindParam(':user_id', $id);
$stmt->bindParam(':product_code', $product_id);
$stmt->bindParam(':stock_out', $qty);
$stmt->execute();

// Insert into product_history (if table exists)
try {
    $colRes = $db->query("SHOW TABLES LIKE 'product_history'");
    if ($colRes && $colRes->rowCount() > 0) {
        $ph = $db->prepare('INSERT INTO product_history (product_id, product_name, barcode, size, qty_changed, previous_qty, updated_qty, action_type, done_by, created_at) VALUES (:product_id, :product_name, :barcode, :size, :qty_changed, :previous_qty, :updated_qty, :action_type, :done_by, NOW())');
        // fetch product info for name/size/barcode
        $p = $db->prepare('SELECT product_name, size, barcode FROM products WHERE id = :product_id');
        $p->bindParam(':product_id', $product_id);
        $p->execute();
        $prod = $p->fetch(PDO::FETCH_ASSOC);
        $product_name = $prod['product_name'] ?? '';
        $size_val = $prod['size'] ?? '';
        $barcode_val = $prod['barcode'] ?? '';
        $previous_qty = $current_qty;
        $updated_qty = $new_qty;
        $action = 'Stock-Out';
        $done_by = isset($_SESSION['username']) ? $_SESSION['username'] : null;
        $ph->bindParam(':product_id', $product_id);
        $ph->bindParam(':product_name', $product_name);
        $ph->bindParam(':barcode', $barcode_val);
        $ph->bindParam(':size', $size_val);
        $ph->bindParam(':qty_changed', $qty);
        $ph->bindParam(':previous_qty', $previous_qty);
        $ph->bindParam(':updated_qty', $updated_qty);
        $ph->bindParam(':action_type', $action);
        $ph->bindParam(':done_by', $done_by);
        $ph->execute();
    }
} catch (Exception $e) {
    // non-fatal: ignore
}


// Check if the update was successful
if ($stmt->rowCount() > 0) {
    // The update was successful, redirect to the product list page
    header('Location: ../inventory.php');
    exit;
} else {
    // The update was not successful, display an error message
    echo 'There was an error updating the product quantity.';
}
