<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get user stats
$orders_query = "SELECT COUNT(*) as total FROM orders WHERE user_id = $user_id";
$orders_result = $conn->query($orders_query);
$total_orders = $orders_result->fetch_assoc()['total'];

$spent_query = "SELECT SUM(final_amount) as total FROM orders WHERE user_id = $user_id AND payment_status = 'completed'";
$spent_result = $conn->query($spent_query);
$total_spent = $spent_result->fetch_assoc()['total'] ?? 0;

$downloads_query = "SELECT COUNT(*) as total FROM downloads WHERE user_id = $user_id";
$downloads_result = $conn->query($downloads_query);
$total_downloads = $downloads_result->fetch_assoc()['total'];

// Get recent orders
$recent_orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5";
$recent_orders_result = $conn->query($recent_orders_query);
$recent_orders = [];
while ($row = $recent_orders_result->fetch_assoc()) {
    $recent_orders[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Shoscho Fashion Hub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-shopping-bag"></i> Shoscho Fashion Hub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">Cart</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item active" href="dashboard.php">Dashboard</a></li>
                            <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>

        <!-- Statistics -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-shopping-bag text-primary" style="font-size: 2rem;"></i>
                        <h3 class="mt-3"><?php echo $total_orders; ?></h3>
                        <p class="text-muted">Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-taka text-success" style="font-size: 2rem;"></i>
                        <h3 class="mt-3"><?php echo formatPrice($total_spent); ?></h3>
                        <p class="text-muted">Total Spent</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-download text-info" style="font-size: 2rem;"></i>
                        <h3 class="mt-3"><?php echo $total_downloads; ?></h3>
                        <p class="text-muted">Total Downloads</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-star text-warning" style="font-size: 2rem;"></i>
                        <h3 class="mt-3">★★★★★</h3>
                        <p class="text-muted">Your Rating</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6">
                <a href="products.php" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-shopping-bag"></i> Buy Products
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <a href="orders.php" class="btn btn-info btn-lg w-100">
                    <i class="fas fa-list"></i> My Orders
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <a href="profile.php" class="btn btn-secondary btn-lg w-100">
                    <i class="fas fa-user"></i> Edit Profile
                </a>
            </div>
        </div>

        <!-- Recent Orders -->
        <?php if (!empty($recent_orders)): ?>
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Recent Orders</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order Number</th>
                                    <th>Date</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                        <td><?php echo formatPrice($order['final_amount']); ?></td>
                                        <td>
                                            <?php 
                                            $badge = match($order['payment_status']) {
                                                'completed' => 'success',
                                                'pending' => 'warning',
                                                default => 'secondary'
                                            };
                                            $text = match($order['payment_status']) {
                                                'completed' => 'Completed',
                                                'pending' => 'Pending',
                                                default => 'Unknown'
                                            };
                                            ?>
                                            <span class="badge bg-<?php echo $badge; ?>"><?php echo $text; ?></span>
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
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
