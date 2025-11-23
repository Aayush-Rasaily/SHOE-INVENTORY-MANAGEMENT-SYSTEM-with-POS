<?php
include 'functions/authentication.php';

// Connect and prepare search params
$db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$from = isset($_GET['from']) ? trim($_GET['from']) : '';
$to = isset($_GET['to']) ? trim($_GET['to']) : '';

$sql = "SELECT * FROM product_history WHERE 1=1";
$params = [];
if ($q !== '') {
    $sql .= " AND (product_name LIKE :q OR barcode LIKE :q)";
    $params[':q'] = "%$q%";
}
if ($from !== '') {
    $sql .= " AND created_at >= :from";
    $params[':from'] = $from . ' 00:00:00';
}
if ($to !== '') {
    $sql .= " AND created_at <= :to";
    $params[':to'] = $to . ' 23:59:59';
}

$sql .= " ORDER BY created_at DESC";
$stmt = $db->prepare($sql);
foreach ($params as $k=>$v) $stmt->bindValue($k,$v);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>History - The Foot's Nepal</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include_once 'functions/sidebar.php'; ?>

        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-light navbar-expand bg-white shadow mb-4 topbar static-top">
                    <div class="container-fluid"><span>THE FOOT's NEPAL POINT OF SALE AND INVENTORY MANAGEMENT SYSTEM</span></div>
                </nav>

                <div class="container-fluid">
                    <h3 class="text-dark mb-4">Product History</h3>

                    <form class="row g-2 mb-3" method="get" action="view-history.php">
                        <div class="col-md-4 col-sm-12"><input type="text" name="q" class="form-control" placeholder="Search product or barcode" value="<?php echo htmlspecialchars($q); ?>"></div>
                        <div class="col-auto"><input type="date" name="from" class="form-control" value="<?php echo htmlspecialchars($from); ?>"></div>
                        <div class="col-auto"><input type="date" name="to" class="form-control" value="<?php echo htmlspecialchars($to); ?>"></div>
                        <div class="col-auto"><button class="btn btn-primary" type="submit">Search</button></div>
                    </form>

                    <div class="card shadow">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Product</th>
                                            <th>Barcode</th>
                                            <th>Size</th>
                                            <th>Qty Changed</th>
                                            <th>Previous</th>
                                            <th>Updated</th>
                                            <th>Action</th>
                                            <th>Done By</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($rows as $r): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($r['id']); ?></td>
                                                <td><?php echo htmlspecialchars($r['product_name']); ?></td>
                                                <td><?php echo htmlspecialchars($r['barcode']); ?></td>
                                                <td><?php echo htmlspecialchars($r['size']); ?></td>
                                                <td><?php echo htmlspecialchars($r['qty_changed']); ?></td>
                                                <td><?php echo htmlspecialchars($r['previous_qty']); ?></td>
                                                <td><?php echo htmlspecialchars($r['updated_qty']); ?></td>
                                                <td>
                                                    <?php
                                                        $a = $r['action_type'];
                                                        $cls = 'badge bg-secondary';
                                                        if ($a === 'Stock-In') $cls = 'badge bg-success';
                                                        if ($a === 'Stock-Out') $cls = 'badge bg-danger';
                                                        if ($a === 'POS-Sale') $cls = 'badge bg-primary';
                                                    ?>
                                                    <span class="<?php echo $cls; ?>"><?php echo htmlspecialchars($a); ?></span>
                                                </td>
                                                <td><?php echo htmlspecialchars($r['done_by']); ?></td>
                                            
                                                <td><?php echo htmlspecialchars($r['created_at']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <footer class="bg-white sticky-footer">
                <div class="container my-auto">
                    <div class="text-center my-auto copyright"><span>Copyright © Inventory & Point of Sale System 2025</span></div>
                </div>
            </footer>
        </div>
    </div>

    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/bs-init.js"></script>
    <script src="assets/js/theme.js"></script>
</body>

</html>
