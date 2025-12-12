<?php
require_once 'config.php';

if (!isAdmin()) {
    redirect('login.php');
}

$message = '';
$error = '';
$action = $_GET['action'] ?? '';

// Get all orders
$orders_query = "SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
$orders_result = $conn->query($orders_query);
$orders = [];
while ($row = $orders_result->fetch_assoc()) {
    $orders[] = $row;
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = sanitize($_POST['order_status']);
    
    if (in_array($new_status, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
        $update_query = "UPDATE orders SET order_status = '$new_status' WHERE id = $order_id";
        if ($conn->query($update_query)) {
            $message = "✅ Order #$order_id status updated to: " . ucfirst($new_status);
            // Refresh orders
            $orders_result = $conn->query($orders_query);
            $orders = [];
            while ($row = $orders_result->fetch_assoc()) {
                $orders[] = $row;
            }
        } else {
            $error = "Error updating order status";
        }
    }
}

// Handle bulk reset
if (isset($_POST['reset_all_orders'])) {
    $update_query = "UPDATE orders SET order_status = 'processing' WHERE order_status != 'cancelled'";
    if ($conn->query($update_query)) {
        $message = "✅ All orders reset to 'Processing' status!";
        // Refresh orders
        $orders_result = $conn->query($orders_query);
        $orders = [];
        while ($row = $orders_result->fetch_assoc()) {
            $orders[] = $row;
        }
    } else {
        $error = "Error resetting orders";
    }
}

// Count orders by status
$status_counts = [];
$status_query = "SELECT order_status, COUNT(*) as count FROM orders GROUP BY order_status";
$status_result = $conn->query($status_query);
while ($row = $status_result->fetch_assoc()) {
    $status_counts[$row['order_status']] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Order Status - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-box"></i> Manage Order Status</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Status Overview -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-muted">Pending</h5>
                                        <h2 class="text-warning"><?php echo $status_counts['pending'] ?? 0; ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-muted">Processing</h5>
                                        <h2 class="text-info"><?php echo $status_counts['processing'] ?? 0; ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-muted">Shipped</h5>
                                        <h2 class="text-primary"><?php echo $status_counts['shipped'] ?? 0; ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-muted">Delivered</h5>
                                        <h2 class="text-success"><?php echo $status_counts['delivered'] ?? 0; ?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="alert alert-info mb-4">
                            <h6><i class="fas fa-info-circle"></i> Quick Actions</h6>
                            <p class="mb-2">Since you're still developing the website, you can reset all orders to "Processing" status:</p>
                            <form method="POST" class="d-inline">
                                <button type="submit" name="reset_all_orders" class="btn btn-warning" onclick="return confirm('Reset all orders to Processing status?')">
                                    <i class="fas fa-sync"></i> Reset All Orders to Processing
                                </button>
                            </form>
                        </div>

                        <!-- Orders Table -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Order Number</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Current Status</th>
                                        <th>Change Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                                            <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                            <td><?php echo htmlspecialchars($order['name']); ?></td>
                                            <td><?php echo formatPrice($order['final_amount']); ?></td>
                                            <td>
                                                <?php
                                                $badge_class = match($order['order_status']) {
                                                    'pending' => 'warning',
                                                    'processing' => 'info',
                                                    'shipped' => 'primary',
                                                    'delivered' => 'success',
                                                    'cancelled' => 'danger',
                                                    default => 'secondary'
                                                };
                                                ?>
                                                <span class="badge bg-<?php echo $badge_class; ?>">
                                                    <?php echo ucfirst($order['order_status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <select name="order_status" class="form-select form-select-sm d-inline-block w-auto">
                                                        <option value="">-- Select --</option>
                                                        <option value="pending" <?php echo $order['order_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="processing" <?php echo $order['order_status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                        <option value="shipped" <?php echo $order['order_status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                                        <option value="delivered" <?php echo $order['order_status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                                        <option value="cancelled" <?php echo $order['order_status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                    </select>
                                                    <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                                </form>
                                            </td>
                                            <td><small><?php echo date('d M Y', strtotime($order['created_at'])); ?></small></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Order Status Guide -->
                        <div class="alert alert-light mt-4">
                            <h6><i class="fas fa-book"></i> Order Status Guide</h6>
                            <ul class="mb-0">
                                <li><strong>Pending:</strong> Order received, awaiting payment confirmation</li>
                                <li><strong>Processing:</strong> Payment confirmed, order is being prepared</li>
                                <li><strong>Shipped:</strong> Order has been shipped to customer</li>
                                <li><strong>Delivered:</strong> Order has been delivered to customer</li>
                                <li><strong>Cancelled:</strong> Order has been cancelled</li>
                            </ul>
                        </div>

                        <div class="mt-4">
                            <a href="admin/dashboard.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
