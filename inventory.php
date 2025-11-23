<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Inventory - The Foot's Nepal Inventory Management System</title>
    <meta name="description" content="The Foot's Nepal Point of Sale and Inventory Management System">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-icons.css">
</head>

<body id="page-top">
    <div id="wrapper">
    <?php
            include_once 'functions/authentication.php';
            include_once 'functions/sidebar.php';
        ?>
        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-light navbar-expand bg-white shadow mb-4 topbar static-top">
                    <div class="container-fluid"><span>THE FOOT's NEPAL POINT OF SALE AND INVENTORY MANAGEMENT SYSTEM</span></div>
                </nav>
                <div class="container-fluid">
                    <h3 class="text-dark mb-4">Inventory Management</h3>
                    <div class="row">
                        <div class="col-md-6 col-xl-4 mb-4">
                            <div class="card shadow border-start-warning py-2">
                                <div class="card-body">
                                    <div class="row align-items-center no-gutters">
                                    <?php
                                            // Connect to the database.
                                            $db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');

                                            // Get the total number of users.
                                            $sql = "SELECT COUNT(*) FROM products";
                                            $stmt = $db->prepare($sql);
                                            $stmt->execute();
                                            $row = $stmt->fetch();
                                            $total_products = $row['COUNT(*)'];

                                            // Display the total number of users.
                                            echo "<div class=\"col me-2\">
                                                    <div class=\"text-uppercase text-info fw-bold text-xs mb-1\"><span>total product</span></div>
                                                    <div class=\"text-dark fw-bold h5 mb-0\"><span>$total_products</span></div>
                                                </div>";

                                            ?>
                                        <div class="col-auto"><i class="fas fa-table fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <p class="text-primary m-0 fw-bold">Product List</p><button class="btn btn-primary btn-icon-split" type="button" data-bs-target="#add-product" data-bs-toggle="modal"><span class="text-white-50 icon"><i class="fas fa-download"></i></span><span class="text-white text">Add Product</span></button>
                        </div>
                        <div class="card-body">
                            <?php
                                // Detect whether `category` column exists. If not, disable category filtering gracefully.
                                $hasCategory = false;
                                try {
                                    $colRes = $db->query("SHOW COLUMNS FROM products LIKE 'category'");
                                    if ($colRes && $colRes->rowCount() > 0) {
                                        $hasCategory = true;
                                    }
                                } catch (Exception $e) {
                                    $hasCategory = false;
                                }

                                // Fetch distinct categories only when column exists
                                if ($hasCategory) {
                                    try {
                                        $catStmt = $db->query("SELECT DISTINCT IFNULL(NULLIF(category,''),'Uncategorized') AS category FROM products ORDER BY category ASC");
                                        $categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
                                    } catch (Exception $e) {
                                        $categories = [];
                                    }
                                } else {
                                    $categories = [];
                                }

                                $current_low = isset($_GET['low_stock']) && $_GET['low_stock']=='1';
                                $current_cat = $_GET['category'] ?? 'all';
                                $current_sort = $_GET['sort'] ?? 'product_name';
                                $current_order = $_GET['order'] ?? 'asc';
                            ?>

                            <form class="row g-2 mb-3" method="get" action="inventory.php">
                                <div class="col-auto form-check" style="padding-top:6px;">
                                    <input class="form-check-input" type="checkbox" name="low_stock" value="1" id="filter-low" <?php echo $current_low? 'checked' : ''; ?> />
                                    <label class="form-check-label" for="filter-low">Low stock (&lt; 5)</label>
                                </div>
                                <div class="col-auto">
                                    <select name="category" class="form-select">
                                        <option value="all">All categories</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php if ($current_cat===$cat) echo 'selected'; ?>><?php echo htmlspecialchars($cat); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <select name="sort" class="form-select">
                                        <option value="product_name" <?php if($current_sort==='product_name') echo 'selected'; ?>>Sort: Name</option>
                                        <option value="price" <?php if($current_sort==='price') echo 'selected'; ?>>Sort: Price</option>
                                        <option value="qty" <?php if($current_sort==='qty') echo 'selected'; ?>>Sort: Quantity</option>
                                        <option value="created" <?php if($current_sort==='created') echo 'selected'; ?>>Sort: Date Added</option>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <select name="order" class="form-select">
                                        <option value="asc" <?php if($current_order==='asc') echo 'selected'; ?>>Ascending</option>
                                        <option value="desc" <?php if($current_order==='desc') echo 'selected'; ?>>Descending</option>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <button class="btn btn-primary" type="submit">Apply</button>
                                    <a class="btn btn-secondary" href="inventory.php">Reset</a>
                                </div>
                            </form>

                            <div class="table-responsive table mt-2" id="dataTable" role="grid" aria-describedby="dataTable_info">
                                <table class="table table-hover table-bordered my-0" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th>Product Code</th>
                                            <th>Product Name</th>
                                            <th>Size</th>
                                            <th>Qty</th>
                                            <th>Price</th>
                                            <th>Product Created</th>
                                            <th>Category</th>
                                            <th>Product Options (Stock In, Stock Out, Update and Remove)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php include_once 'functions/view-products.php'; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <footer class="bg-white sticky-footer">
                <div class="container my-auto">
                    <div class="text-center my-auto copyright"><span>Copyright © Inventory &amp; Point of Sale System 2025</span></div>
                </div>
            </footer>
        </div><a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a>
    </div>
    <div class="modal fade" role="dialog" tabindex="-1" id="add-product">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Product</h4><button class="btn-close" type="button" aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Product Information</p>
                    <form class="text-center" action="functions/add-product.php" method="post">
                        <div class="mb-3"><input class="form-control" type="text" pattern="^(?!\s).*$" name="product_name" placeholder="Product Name" required=""></div>
                        <div class="mb-3"><input class="form-control" type="number" name="size" placeholder="Size" required=""></div>
                        <div class="mb-3"><input class="form-control" type="number" name="qty" placeholder="Quantity"></div>
                        <div class="mb-3"><input class="form-control" type="text" name="category" placeholder="Category (optional)"></div>
                        <div class="mb-3"><input class="form-control" type="number" name="price" placeholder="Price" required=""></div>
                        <div class="mb-3"><button class="btn btn-primary d-block w-100" type="submit">Add Product</button></div>
                    </form>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Close</button></div>
            </div>
        </div>
    </div>
    <div class="modal fade" role="dialog" tabindex="-1" id="update-product">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Update Product</h4><button class="btn-close" type="button" aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Product Information</p>
                    <form class="text-center" action="functions/update-product.php"  method="post">
                        <input type="hidden" name="product_id">
                        <div class="mb-3"><input class="form-control" type="text" pattern="^(?!\s).*$" name="product_name" placeholder="Product Name" required=""></div>
                        <div class="mb-3"><input class="form-control" type="number" name="size" placeholder="Size" required=""></div>
                        <div class="mb-3"><input class="form-control" type="number" name="qty" placeholder="Quantity"></div>
                            <div class="mb-3"><input class="form-control" type="text" name="category" placeholder="Category (optional)"></div>
                        <div class="mb-3"><input class="form-control" type="number" name="price" placeholder="Price" required=""></div>
                        <div class="mb-3"><button class="btn btn-primary d-block w-100" type="submit">Update Product</button></div>
                    </form>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Close</button></div>
            </div>
        </div>
    </div>
    <div class="modal fade" role="dialog" tabindex="-1" id="stock-in">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Stock-In</h4><button class="btn-close" type="button" aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Product Information</p>
                    <form class="text-center" action="functions/stock-in.php" method="post">
                        <input type="hidden" name="product_id">
                        <div class="mb-3"><input class="form-control" type="text" name="qty" placeholder="Quantity" required></div>
                        <div class="mb-3"><button class="btn btn-primary d-block w-100" type="submit">Stock In</button></div>
                    </form>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Close</button></div>
            </div>
        </div>
    </div>
    <div class="modal fade" role="dialog" tabindex="-1" id="stock-out">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Stock-out</h4><button class="btn-close" type="button" aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Product Information</p>
                    <form class="text-center" action="functions/stock-out.php" method="post">
                        <input type="hidden" name="product_id">
                        <div class="mb-3"><input class="form-control" type="text" name="qty" placeholder="Quantity" required></div>
                        <div class="mb-3"><button class="btn btn-primary d-block w-100" type="submit">Stock out</button></div>
                    </form>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Close</button></div>
            </div>
        </div>
    </div>
    <div class="modal fade" role="dialog" tabindex="-1" id="confirmation">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4><button class="btn-close" type="button" aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                <p>Are you sure you want to remove this product?</p>
                </div>
                <form action="functions/remove-product.php" method="post">
                <input type="hidden" name="product_id">
                <div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Close</button><button class="btn btn-danger" type="submit">Remove</button></div>
                </form>
            </div>
        </div>
    </div>
    <!-- Barcode Details Modal -->
    <div class="modal fade" role="dialog" tabindex="-1" id="barcode-details-modal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Product Details</h4>
                    <button class="btn-close" type="button" aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="barcode-details-content">Loading...</p>
                    <div id="barcode-image" style="text-align:center;margin-top:10px;"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Close</button></div>
            </div>
        </div>
    </div>
    <script src="assets/js/jquery.min.js"></script>
    <script>
        
        $('button[data-bs-target="#stock-in"]').on('click', function() {
        // Get the user ID from the data attribute.
        var product_id = $(this).data('product-id');
        console.log(product_id);
        // Set the value of all input fields with the name "userid" to the user ID.
        $('input[name="product_id"]').each(function() {
            $(this).val(product_id);
        });
        });

        $('button[data-bs-target="#stock-out"]').on('click', function() {
        // Get the user ID from the data attribute.
        var product_id = $(this).data('product-id');
        console.log(product_id);
        // Set the value of all input fields with the name "userid" to the user ID.
        $('input[name="product_id"]').each(function() {
            $(this).val(product_id);
        });
        });

        $('button[data-bs-target="#update-product"]').on('click', function() {
        var btn = $(this);
        var product_id = btn.data('product-id');
        var name = btn.data('product-name') || '';
        var size = btn.data('size') || '';
        var qty = btn.data('qty') || '';
        var price = btn.data('price') || '';
        var category = btn.data('category') || '';
        console.log('update modal:', product_id, name);
        var modal = $('#update-product');
        modal.find('input[name="product_id"]').val(product_id);
        modal.find('input[name="product_name"]').val(name);
        modal.find('input[name="size"]').val(size);
        modal.find('input[name="qty"]').val(qty);
        modal.find('input[name="price"]').val(price);
        modal.find('input[name="category"]').val(category);
        });

        $('button[data-bs-target="#confirmation"]').on('click', function() {
        // Get the user ID from the data attribute.
        var product_id = $(this).data('product-id');
        console.log(product_id);
        // Set the value of all input fields with the name "userid" to the user ID.
        $('input[name="product_id"]').each(function() {
            $(this).val(product_id);
        });
        });
    </script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/bs-init.js"></script>
    <script src="assets/js/theme.js"></script>

    <script>
    // Handler for barcode details (runs after bootstrap JS is loaded)
    $(document).on('click', '.btn-barcode-details', function() {
        var code = $(this).data('barcode');
        if (!code) return;
        $('#barcode-details-content').text('Loading...');
        $('#barcode-image').html('');
        $.getJSON('functions/barcode_lookup.php', { code: code })
            .done(function(data) {
                var html = '<strong>' + (data.product_name || '') + '</strong><br>';
                html += 'Price: ' + (data.price || '') + '<br>';
                html += 'Quantity: ' + (data.qty || '') + '<br>';
                html += 'Size: ' + (data.size || '') + '<br>';
                html += 'Created: ' + (data.created || '') + '<br>';
                html += 'Barcode: ' + (data.barcode || '') + '<br>';
                $('#barcode-details-content').html(html);
                $('#barcode-image').html('<img src="functions/barcode.php?code=' + encodeURIComponent(code) + '" alt="barcode" style="height:60px;" />');
                var modalEl = document.getElementById('barcode-details-modal');
                var bsModal = new bootstrap.Modal(modalEl, {});
                bsModal.show();
            })
            .fail(function(xhr) {
                var msg = 'Unable to fetch details';
                if (xhr.responseJSON && xhr.responseJSON.error) msg = xhr.responseJSON.error;
                $('#barcode-details-content').text(msg);
                var modalEl = document.getElementById('barcode-details-modal');
                var bsModal = new bootstrap.Modal(modalEl, {});
                bsModal.show();
            });
    });
    </script>

    <?php
// Check for low stock products
$lowStockQuery = $db->query("SELECT product_name, qty FROM products WHERE qty < 5");
if ($lowStockQuery->rowCount() > 0) {
    $lowStockItems = "";
    while ($row = $lowStockQuery->fetch(PDO::FETCH_ASSOC)) {
        $lowStockItems .= $row['product_name'] . " (Qty: " . $row['qty'] . ")\\n";
    }

    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Restock Needed!',
            text: 'These products are low in stock:\\n$lowStockItems',
            confirmButtonText: 'OK'
        });
    </script>
    ";
}
?>

</body>

</html>