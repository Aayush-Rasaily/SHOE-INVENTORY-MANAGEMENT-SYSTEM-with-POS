<?php
include 'functions/authentication.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Dashboard - The Foot's Nepal Point of Sale and Inventory Management System</title>
    <meta name="description" content="The Foot's Nepal Point of Sale and Inventory Management System">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-badges.css">
    <link rel="stylesheet" href="assets/css/Pricing-Centered-icons.css">

    <!-- SWEETALERT FOR POPUP -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body id="page-top">
    <div id="wrapper">
        <?php
        include_once 'functions/authentication.php';
        include_once 'functions/sidebar.php';

        // LOW STOCK CHECK FOR POPUP (ACCURATE COUNT)
        try {
            $db = new PDO('mysql:host=localhost;dbname=db_hash', 'root', '');
            $query = $db->query("SELECT COUNT(DISTINCT id) AS total FROM products WHERE qty < 5");
            $lowStockCount = $query->fetch(PDO::FETCH_ASSOC)['total'];
        } catch (PDOException $e) {
            $lowStockCount = 0;
        }
        ?>

        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-light navbar-expand bg-white shadow mb-4 topbar static-top">
                    <div class="container-fluid">
                        <span>THE FOOT's NEPAL POINT OF SALE AND INVENTORY MANAGEMENT SYSTEM</span>
                    </div>
                </nav>

                <div class="container-fluid">
                    <div class="d-sm-flex justify-content-between align-items-center mb-4">
                        <h3 class="text-dark mb-0">Dashboard</h3>
                    </div>

                    <!-- LOW STOCK POPUP -->
                    <?php if ($lowStockCount > 0): ?>
                        <script>
                            Swal.fire({
                                icon: 'warning',
                                title: 'Low Stock Alert ⚠',
                                text: '<?php echo $lowStockCount; ?> products have low stock!',
                                confirmButtonText: 'Go to Inventory',
                                showCancelButton: true,
                                cancelButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'inventory.php';
                                }
                            });
                        </script>
                    <?php endif; ?>

                    <!-- CARDS SECTION -->
                    <div class="row">
                        <div class="col-md-6 col-xl-3 mb-4">
                            <div class="card shadow border-start-primary py-2">
                                <div class="card-body">
                                    <div class="row align-items-center no-gutters">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span>Total Cashier</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span><?php include_once 'functions/dashboard-users.php'; ?></span></div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3 mb-4">
                            <div class="card shadow border-start-primary py-2">
                                <div class="card-body">
                                    <div class="row align-items-center no-gutters">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span>Earnings (today)</span></div>
                                            <div class="text-dark fw-bold h5 mb-0">Rs. <?php include_once 'functions/dashboard-today-sales.php'; ?></div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-calendar-day fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3 mb-4">
                            <div class="card shadow border-start-success py-2">
                                <div class="card-body">
                                    <div class="row align-items-center no-gutters">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-success fw-bold text-xs mb-1"><span>Earnings (month)</span></div>
                                            <div class="text-dark fw-bold h5 mb-0">Rs. <?php include_once 'functions/dashboard-month-sales.php'; ?></div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-calendar-alt fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-3 mb-4">
                            <div class="card shadow border-start-success py-2">
                                <div class="card-body">
                                    <div class="row align-items-center no-gutters">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-success fw-bold text-xs mb-1"><span>Earnings (annual)</span></div>
                                            <div class="text-dark fw-bold h5 mb-0">Rs. <?php include_once 'functions/dashboard-year-sales.php'; ?></div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-coins fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SALES CHART -->
                    <div class="card-body">
                        <div class="chart-area">
                            <?php include_once 'functions/dashboard-chart.php'; ?>
                        </div>
                    </div>

                </div>
            </div>

            <footer class="bg-white sticky-footer">
                <div class="container my-auto">
                    <div class="text-center my-auto"><span>Copyright © Inventory & Point of Sale System 2025</span></div>
                </div>
            </footer>
        </div>
    </div>

    <!-- JS FILES -->
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/chart.min.js"></script>
    <script src="assets/js/bs-init.js"></script>
    <script src="assets/js/theme.js"></script>
</body>
</html>
