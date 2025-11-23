<?php
session_start();
// Get the user ID
$user_id = $_SESSION['id'];

// Get the total sales
$sales = $_POST['total_sales'];

// Get the amount
$amount = $_POST['amount'];

// Get the discount
$discount = $_POST['discount'];

if ($discount == null) {
    $discount = 0;
}

if ($amount == null) {
    $amount = 0;
}

// Calculate the discounted sales
$discounted_sales = $sales - $discount ;
$payment = $amount + $discount;
if ($payment < $_POST['total_sales']) {
    header('Location: ../insufficient.php?discount='.$discount.'&amount='.$amount.'&sales='.$sales.'&payment='.$payment);
    exit;
}


// Connect to the database
$db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');

// Insert a new row into the transaction table
$sql = "INSERT INTO `transaction` (`user_id`, `sales`, `discounted_sales`, `amount`, `created`) VALUES (:user_id, :sales, :discounted_sales, :amount, NOW())";
$stmt = $db->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':sales', $sales);
$stmt->bindParam(':amount', $amount);
$stmt->bindParam(':discounted_sales', $discounted_sales);
$stmt->execute();

// Before marking legacy cart/history as success, record each sold item into product_history
try {
    $hasPH = false;
    $t = $db->query("SHOW TABLES LIKE 'product_history'");
    if ($t && $t->rowCount() > 0) $hasPH = true;

    if ($hasPH) {
        $cartStmt = $db->prepare('SELECT * FROM history WHERE user_id = :user_id AND (status IS NULL OR status = "")');
        $cartStmt->bindParam(':user_id', $user_id);
        $cartStmt->execute();
        $items = $cartStmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($items as $it) {
            $prodId = $it['product_id'];
            $soldQty = $it['qty'];
            // current qty in products (pos-add-item already decremented when added to cart)
            $pstmt = $db->prepare('SELECT product_name, size, barcode, qty FROM products WHERE id = :id');
            $pstmt->bindParam(':id', $prodId);
            $pstmt->execute();
            $prod = $pstmt->fetch(PDO::FETCH_ASSOC);
            $currentQty = isset($prod['qty']) ? (int)$prod['qty'] : 0;
            $previous_qty = $currentQty + (int)$soldQty;
            $updated_qty = $currentQty;

            $ins = $db->prepare('INSERT INTO product_history (product_id, product_name, barcode, size, qty_changed, previous_qty, updated_qty, action_type, done_by, created_at) VALUES (:product_id, :product_name, :barcode, :size, :qty_changed, :previous_qty, :updated_qty, :action_type, :done_by, NOW())');
            $action = 'POS-Sale';
            $done_by = isset($_SESSION['username']) ? $_SESSION['username'] : null;
            $ins->bindParam(':product_id', $prodId);
            $ins->bindParam(':product_name', $prod['product_name']);
            $ins->bindParam(':barcode', $prod['barcode']);
            $ins->bindParam(':size', $prod['size']);
            $ins->bindParam(':qty_changed', $soldQty);
            $ins->bindParam(':previous_qty', $previous_qty);
            $ins->bindParam(':updated_qty', $updated_qty);
            $ins->bindParam(':action_type', $action);
            $ins->bindParam(':done_by', $done_by);
            $ins->execute();
        }
    }
} catch (Exception $e) {
    // ignore non-fatal
}

// Mark legacy history rows as successful
$sql = "UPDATE history SET status = 'success' WHERE user_id = :user_id";
$stmt = $db->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();


// Check if the insert was successful
if ($stmt->rowCount() > 0) {
    // The insert was successful, redirect to the success page
    header('Location: ../success.php?sales='.$sales.'&discount='.$discount.'&amount='.$amount.'&discounted_sales='.$discounted_sales);
    exit;
} else {
    // The insert was not successful, display an error message
    echo 'There was an error saving the transaction.';
}

?>