<?php
require_once '../config.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Get statistics - Real Live Data
$total_users_query = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$total_users = $conn->query($total_users_query)->fetch_assoc()['total'] ?? 0;

$total_products_query = "SELECT COUNT(*) as total FROM products WHERE status = 'active'";
$total_products = $conn->query($total_products_query)->fetch_assoc()['total'] ?? 0;

$total_orders_query = "SELECT COUNT(*) as total FROM orders";
$total_orders = $conn->query($total_orders_query)->fetch_assoc()['total'] ?? 0;

$total_revenue_query = "SELECT SUM(final_amount) as total FROM orders WHERE payment_status = 'completed'";
$total_revenue = $conn->query($total_revenue_query)->fetch_assoc()['total'] ?? 0;

// Get pending orders count
$pending_orders_query = "SELECT COUNT(*) as total FROM orders WHERE order_status = 'pending'";
$pending_orders = $conn->query($pending_orders_query)->fetch_assoc()['total'] ?? 0;

// Get completed orders count
$completed_orders_query = "SELECT COUNT(*) as total FROM orders WHERE order_status = 'completed'";
$completed_orders = $conn->query($completed_orders_query)->fetch_assoc()['total'] ?? 0;

// Get recent orders with customer details
$recent_orders_query = "SELECT o.*, u.name as customer_name FROM orders o 
                        LEFT JOIN users u ON o.customer_email = u.email 
                        ORDER BY o.created_at DESC LIMIT 10";
$recent_orders_result = $conn->query($recent_orders_query);
$recent_orders = [];
while ($row = $recent_orders_result->fetch_assoc()) {
    $recent_orders[] = $row;
}

// Get top products by downloads
$top_products_query = "SELECT id, name, downloads_count, price, category_id FROM products 
                       WHERE status = 'active' 
                       ORDER BY downloads_count DESC LIMIT 5";
$top_products_result = $conn->query($top_products_query);
$top_products = [];
while ($row = $top_products_result->fetch_assoc()) {
    $top_products[] = $row;
}

// Get today's revenue
$today_revenue_query = "SELECT SUM(final_amount) as total FROM orders 
                        WHERE payment_status = 'completed' 
                        AND DATE(created_at) = CURDATE()";
$today_revenue = $conn->query($today_revenue_query)->fetch_assoc()['total'] ?? 0;

// Get this month's revenue
$month_revenue_query = "SELECT SUM(final_amount) as total FROM orders 
                        WHERE payment_status = 'completed' 
                        AND MONTH(created_at) = MONTH(CURDATE()) 
                        AND YEAR(created_at) = YEAR(CURDATE())";
$month_revenue = $conn->query($month_revenue_query)->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Shoscho Fashion Hub</title>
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
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fas fa-chart-line"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="products.php">
                                <i class="fas fa-box"></i> Product Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="orders.php">
                                <i class="fas fa-shopping-cart"></i> Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php">
                                <i class="fas fa-users"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="coupons.php">
                                <i class="fas fa-ticket-alt"></i> Coupons
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="categories.php">
                                <i class="fas fa-list"></i> Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="support.php">
                                <i class="fas fa-headset"></i> Support
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="settings.php">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reports.php">
                                <i class="fas fa-file-alt"></i> Reports
                            </a>
                        </li>
                        <hr class="bg-secondary">
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php">
                                <i class="fas fa-home"></i> View Website
                            </a>
                        </li>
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
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar">
                        <span class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    </div>
                </div>

                <!-- Statistics - Real Live Data -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Total Users</p>
                                        <h3 class="mb-0"><?php echo $total_users; ?></h3>
                                        <small class="text-success">Active Users</small>
                                    </div>
                                    <i class="fas fa-users text-primary" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Active Products</p>
                                        <h3 class="mb-0"><?php echo $total_products; ?></h3>
                                        <small class="text-info">For Sale</small>
                                    </div>
                                    <i class="fas fa-box text-success" style="font-size: 2rem;"></i>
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
                                        <small class="text-warning">All Time</small>
                                    </div>
                                    <i class="fas fa-shopping-cart text-warning" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Total Revenue</p>
                                        <h3 class="mb-0"><?php echo formatPrice($total_revenue); ?></h3>
                                        <small class="text-success">Completed</small>
                                    </div>
                                    <i class="fas fa-taka text-info" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Statistics -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Today Revenue</p>
                                        <h3 class="mb-0"><?php echo formatPrice($today_revenue); ?></h3>
                                        <small class="text-info">Today's Sales</small>
                                    </div>
                                    <i class="fas fa-calendar-day text-success" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">This Month Revenue</p>
                                        <h3 class="mb-0"><?php echo formatPrice($month_revenue); ?></h3>
                                        <small class="text-info">Monthly Sales</small>
                                    </div>
                                    <i class="fas fa-calendar-alt text-primary" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Pending Orders</p>
                                        <h3 class="mb-0"><?php echo $pending_orders; ?></h3>
                                        <small class="text-warning">Awaiting Processing</small>
                                    </div>
                                    <i class="fas fa-hourglass-half text-warning" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Completed Orders</p>
                                        <h3 class="mb-0"><?php echo $completed_orders; ?></h3>
                                        <small class="text-success">Successfully Delivered</small>
                                    </div>
                                    <i class="fas fa-check-circle text-success" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Orders</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order Number</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                            <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                            <td><?php echo formatPrice($order['final_amount']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $order['payment_status'] === 'completed' ? 'success' : 'warning'; ?>">
                                                    <?php echo $order['payment_status'] === 'completed' ? 'Completed' : 'Pending'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo $order['order_status'] === 'completed' ? 'success' : 'info'; ?>">
                                                    <?php echo $order['order_status'] === 'completed' ? 'Completed' : 'Processing'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">
                                                    Details
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <a href="orders.php" class="btn btn-outline-primary">View All Orders</a>
                    </div>
                </div>

                <!-- Top Products -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Top Products</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Products</th>
                                        <th>Price</th>
                                        <th>Download</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($top_products as $product): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                                            <td><?php echo formatPrice($product['price']); ?></td>
                                            <td><?php echo $product['downloads_count']; ?></td>
                                            <td>
                                                <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">
                                                    Edit
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <a href="products.php" class="btn btn-outline-primary">View All Products</a>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>
