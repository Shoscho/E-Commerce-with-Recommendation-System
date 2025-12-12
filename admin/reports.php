<?php
require_once '../config.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Get statistics
$total_revenue_query = "SELECT SUM(final_amount) as total FROM orders WHERE payment_status = 'completed'";
$total_revenue = $conn->query($total_revenue_query)->fetch_assoc()['total'] ?? 0;

$total_orders_query = "SELECT COUNT(*) as total FROM orders";
$total_orders = $conn->query($total_orders_query)->fetch_assoc()['total'];

$total_users_query = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$total_users = $conn->query($total_users_query)->fetch_assoc()['total'];

$total_products_query = "SELECT COUNT(*) as total FROM products";
$total_products = $conn->query($total_products_query)->fetch_assoc()['total'];

// Monthly revenue
$monthly_revenue_query = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(final_amount) as total 
                         FROM orders WHERE payment_status = 'completed' 
                         GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
                         ORDER BY month DESC LIMIT 12";
$monthly_revenue_result = $conn->query($monthly_revenue_query);
$monthly_revenue = [];
while ($row = $monthly_revenue_result->fetch_assoc()) {
    $monthly_revenue[] = $row;
}

// Top selling products
$top_products_query = "SELECT p.name, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.product_price) as revenue
                      FROM order_items oi
                      JOIN products p ON oi.product_id = p.id
                      GROUP BY oi.product_id
                      ORDER BY total_sold DESC LIMIT 10";
$top_products_result = $conn->query($top_products_query);
$top_products = [];
while ($row = $top_products_result->fetch_assoc()) {
    $top_products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block bg-dark sidebar admin-sidebar">
                <div class="position-sticky pt-3">
                    <h5 class="text-white px-3 mb-4">Admin Panel</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-chart-line"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="reports.php">
                                <i class="fas fa-file-alt"></i> Reports
                            </a>
                        </li>
                        <hr class="bg-secondary">
                        <li class="nav-item">
                            <a class="nav-link" href="../logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4 admin-content">
                <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Reports and Analytics</h1>
                </div>

                <!-- Statistics -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Total Revenue</p>
                                        <h3 class="mb-0"><?php echo formatPrice($total_revenue); ?></h3>
                                    </div>
                                    <i class="fas fa-taka text-success" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Total Orders</p>
                                        <h3 class="mb-0"><?php echo $total_orders; ?></h3>
                                    </div>
                                    <i class="fas fa-shopping-cart text-primary" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Total Users</p>
                                        <h3 class="mb-0"><?php echo $total_users; ?></h3>
                                    </div>
                                    <i class="fas fa-users text-info" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Total Products</p>
                                        <h3 class="mb-0"><?php echo $total_products; ?></h3>
                                    </div>
                                    <i class="fas fa-box text-warning" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Products -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Top Selling Products</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Products</th>
                                        <th>Sales</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($top_products as $product): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                                            <td><?php echo $product['total_sold']; ?></td>
                                            <td><?php echo formatPrice($product['revenue']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
