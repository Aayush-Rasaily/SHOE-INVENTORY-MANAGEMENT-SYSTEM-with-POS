<?php
// Connect to the database
$db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');

// Get the form data
$product_name = $_POST['product_name'];
$size = $_POST['size'];
$qty = $_POST['qty'];
$price = $_POST['price'];
$category = isset($_POST['category']) ? trim($_POST['category']) : '';

// 🔹 1. GENERATE BARCODE (6-digit random number)
$barcode = rand(100000, 999999);  // You can also use uniqid() if needed

// 🔹 2. CHECK IF PRODUCT WITH SAME NAME & SIZE ALREADY EXISTS
$sql = "SELECT * FROM products WHERE product_name = :product_name AND size = :size";
$stmt = $db->prepare($sql);
$stmt->bindParam(':size', $size);
$stmt->bindParam(':product_name', $product_name);
$stmt->execute();
$results = $stmt->fetchAll();

// If product already exists → show error
if (count($results) > 0) {
    header('Location: ../404.php?message=Product already exists.&error=Adding Product');
    exit;
}

// 🔹 3. INSERT INTO DATABASE (NOW INCLUDING BARCODE FIELD)
// Determine whether `category` column exists and build SQL accordingly
$hasCategory = false;
try {
    $colRes = $db->query("SHOW COLUMNS FROM products LIKE 'category'");
    if ($colRes && $colRes->rowCount() > 0) $hasCategory = true;
} catch (Exception $e) {
    $hasCategory = false;
}

if ($hasCategory) {
    $sql = "INSERT INTO products (product_name, size, qty, price, barcode, created, category) VALUES (:product_name, :size, :qty, :price, :barcode, NOW(), :category)";
} else {
    $sql = "INSERT INTO products (product_name, size, qty, price, barcode, created) VALUES (:product_name, :size, :qty, :price, :barcode, NOW())";
}

$stmt = $db->prepare($sql);

// Bind values from form + generated barcode
$stmt->bindParam(':product_name', $product_name);
$stmt->bindParam(':size', $size);
$stmt->bindParam(':qty', $qty);
$stmt->bindParam(':price', $price);
$stmt->bindParam(':barcode', $barcode);
if ($hasCategory) {
    $stmt->bindParam(':category', $category);
}

// Execute
$stmt->execute();

// 🔹 4. CHECK IF INSERT SUCCESSFUL
if ($stmt->rowCount() > 0) {
    header('Location: ../inventory.php');
} else {
    echo 'An error occurred while adding product.';
}
?>
