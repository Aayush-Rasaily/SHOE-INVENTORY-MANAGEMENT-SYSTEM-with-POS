<?php

// Connect to the database
$db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');

// Read filters and sorting from GET
$lowStock = (isset($_GET['low_stock']) && $_GET['low_stock'] == '1');
$category = (isset($_GET['category']) && $_GET['category'] !== 'all') ? $_GET['category'] : null;

// Check whether category column exists; if not, ignore category filter
$hasCategory = false;
try {
    $colRes = $db->query("SHOW COLUMNS FROM products LIKE 'category'");
    if ($colRes && $colRes->rowCount() > 0) $hasCategory = true;
} catch (Exception $e) {
    $hasCategory = false;
}
$allowedSort = ['price','qty','created','product_name'];
// Read requested sort safely (avoid undefined index)
$requestedSort = isset($_GET['sort']) ? $_GET['sort'] : 'product_name';
$sort = in_array($requestedSort, $allowedSort) ? $requestedSort : 'product_name';
// Ensure order is either ASC or DESC
$order = (isset($_GET['order']) && strtolower($_GET['order']) === 'desc') ? 'DESC' : 'ASC';

// Build base SQL
$sql = 'SELECT * FROM products';
$clauses = [];
$params = [];
if ($lowStock) {
    $clauses[] = 'qty < :low_threshold';
    $params[':low_threshold'] = 5;
}
if ($category && $hasCategory) {
    $clauses[] = 'category = :category';
    $params[':category'] = $category;
}
if (!empty($clauses)) {
    $sql .= ' WHERE ' . implode(' AND ', $clauses);
}

// Safe order by - we validated $sort against a whitelist
$sql .= " ORDER BY $sort $order";

$stmt = $db->prepare($sql);
foreach ($params as $k=>$v) $stmt->bindValue($k, $v);
$stmt->execute();
$results = $stmt->fetchAll();

// Loop through the results and add them to the table
foreach ($results as $row) {

    // Check quantity – if less than 5, apply red background
    $row_class = ($row['qty'] < 5) ? 'table-danger' : '';
    $code_display = !empty($row['barcode']) ? $row['barcode'] : $row['id'];
    $category_display = (isset($row['category']) && $row['category'] !== '') ? $row['category'] : 'Uncategorized';
?>
    <tr class="<?php echo $row_class; ?>">
        <td>
            <div style="display:flex;align-items:center;gap:8px;">
                <img src="functions/barcode.php?code=<?php echo urlencode($code_display); ?>" alt="barcode" style="height:40px;" />
                <div><?php echo htmlspecialchars($code_display); ?></div>
            </div>
        </td>
        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
        <td><?php echo htmlspecialchars($row['size']); ?></td>
        <td><?php echo htmlspecialchars($row['qty']); ?></td>
        <td><?php echo htmlspecialchars($row['price']); ?></td>
        <td><?php echo htmlspecialchars($row['created']); ?></td>
        <td><?php echo htmlspecialchars($category_display); ?></td>
        <td>
            <button class="btn btn-success btn-icon-split" type="button" style="margin: 2px;" data-bs-target="#stock-in" data-bs-toggle="modal" data-product-id="<?php echo $row['id']; ?>"><span class="text-white-50 icon"><i class="fas fa-arrow-up"></i></span><span class="text-white text">Stock In</span></button>
            <button class="btn btn-info btn-icon-split" type="button" style="margin: 2px;" data-bs-target="#stock-out" data-bs-toggle="modal" data-product-id="<?php echo $row['id']; ?>"><span class="text-white-50 icon"><i class="fas fa-arrow-down"></i></span><span class="text-white text">Stock Out</span></button>
            <button class="btn btn-warning btn-icon-split" type="button" style="margin: 2px;" data-bs-target="#update-product" data-bs-toggle="modal"
                    data-product-id="<?php echo $row['id']; ?>"
                    data-product-name="<?php echo htmlspecialchars($row['product_name'], ENT_QUOTES); ?>"
                    data-size="<?php echo htmlspecialchars($row['size'], ENT_QUOTES); ?>"
                    data-qty="<?php echo htmlspecialchars($row['qty'], ENT_QUOTES); ?>"
                    data-price="<?php echo htmlspecialchars($row['price'], ENT_QUOTES); ?>"
                    data-category="<?php echo htmlspecialchars($category_display, ENT_QUOTES); ?>"
            ><span class="text-white-50 icon"><i class="fas fa-exclamation-triangle"></i></span><span class="text-white text">Update</span></button>
            <button class="btn btn-danger btn-icon-split" type="button" style="margin: 2px;" data-bs-target="#confirmation" data-bs-toggle="modal" data-product-id="<?php echo $row['id']; ?>"><span class="text-white-50 icon"><i class="fas fa-trash"></i></span><span class="text-white text">Remove</span></button>
            <button class="btn btn-secondary btn-icon-split btn-barcode-details" type="button" style="margin: 2px;" data-barcode="<?php echo htmlspecialchars($code_display); ?>"><span class="text-white-50 icon"><i class="fas fa-barcode"></i></span><span class="text-white text">Details</span></button>
        </td>
    </tr>
<?php
}
?>