<?php


// Get the product ID from the POST request
$product_id = $_POST['product_id'];

// Get the product name, size, and price from the POST request
$product_name = $_POST['product_name'];
$size = $_POST['size'];
$price = $_POST['price'];
$qty = isset($_POST['qty']) ? $_POST['qty'] : null;
$category = isset($_POST['category']) ? trim($_POST['category']) : '';

// Connect to the database
$db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');

// Start session if needed to capture the user performing update
if (session_status() === PHP_SESSION_NONE) session_start();

// Fetch current product record for history/audit
$oldStmt = $db->prepare('SELECT product_name, size, qty, barcode FROM products WHERE id = :id');
$oldStmt->bindParam(':id', $product_id);
$oldStmt->execute();
$old = $oldStmt->fetch(PDO::FETCH_ASSOC);
$old_name = $old['product_name'] ?? '';
$old_size = $old['size'] ?? '';
$old_qty = isset($old['qty']) ? (int)$old['qty'] : 0;
$old_barcode = $old['barcode'] ?? '';

// Check if the product already exists in the database
$sql = "SELECT * FROM products WHERE product_name = :product_name AND size = :size AND id != :product_id";
$stmt = $db->prepare($sql);
$stmt->bindParam(':product_name', $product_name);
$stmt->bindParam(':size', $size);
$stmt->bindParam(':product_id', $product_id);
$stmt->execute();
$results = $stmt->fetchAll();

// If the product already exists in the database, do nothing
if (count($results) > 0) {

    header('Location: ../404.php?message=Product already exists in the database.&error=Product Name Already Exist');
    exit;
}

// Update the product in the database
// Check whether `category` column exists before including it in the update
$hasCategory = false;
try {
  $colRes = $db->query("SHOW COLUMNS FROM products LIKE 'category'");
  if ($colRes && $colRes->rowCount() > 0) $hasCategory = true;
} catch (Exception $e) {
  $hasCategory = false;
}

if ($hasCategory) {
  $sql = "UPDATE products SET product_name = :product_name, size = :size, price = :price, qty = :qty, category = :category WHERE id = :product_id";
} else {
  $sql = "UPDATE products SET product_name = :product_name, size = :size, price = :price, qty = :qty WHERE id = :product_id";
}

$stmt = $db->prepare($sql);
$stmt->bindParam(':product_name', $product_name);
$stmt->bindParam(':size', $size);
$stmt->bindParam(':price', $price);
$stmt->bindParam(':qty', $qty);
if ($hasCategory) {
  $stmt->bindParam(':category', $category);
}
$stmt->bindParam(':product_id', $product_id);
$stmt->execute();

// Check if the update was successful
// After update, insert audit into product_history and optionally update historical metadata
try {
    $t = $db->query("SHOW TABLES LIKE 'product_history'");
    if ($t && $t->rowCount() > 0) {
        // Insert an update record
        $ph = $db->prepare('INSERT INTO product_history (product_id, product_name, barcode, size, qty_changed, previous_qty, updated_qty, action_type, done_by, created_at) VALUES (:product_id, :product_name, :barcode, :size, :qty_changed, :previous_qty, :updated_qty, :action_type, :done_by, NOW())');
        $action = 'Product-Update';
        $done_by = isset($_SESSION['username']) ? $_SESSION['username'] : null;
        $qty_changed = 0;
        $previous_qty = $old_qty;
        $updated_qty = isset($qty) ? (int)$qty : $old_qty;

        $ph->bindParam(':product_id', $product_id);
        $ph->bindParam(':product_name', $product_name);
        $ph->bindParam(':barcode', $old_barcode);
        $ph->bindParam(':size', $size);
        $ph->bindParam(':qty_changed', $qty_changed);
        $ph->bindParam(':previous_qty', $previous_qty);
        $ph->bindParam(':updated_qty', $updated_qty);
        $ph->bindParam(':action_type', $action);
        $ph->bindParam(':done_by', $done_by);
        $ph->execute();

        // Update existing product_history rows to reflect new product metadata (name/size/barcode)
        $upd = $db->prepare('UPDATE product_history SET product_name = :new_name, size = :new_size, barcode = :new_barcode WHERE product_id = :product_id');
        $upd->bindParam(':new_name', $product_name);
        $upd->bindParam(':new_size', $size);
        $upd->bindParam(':new_barcode', $old_barcode);
        $upd->bindParam(':product_id', $product_id);
        $upd->execute();
    }
} catch (Exception $e) {
    // ignore non-fatal
}

if ($stmt->rowCount() > 0) {
  header('Location: ../inventory.php');
} else {
  echo 'Error updating product.';
}

?>