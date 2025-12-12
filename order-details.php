<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($order_id === 0) {
    redirect('orders.php');
}

// Get order
$order_query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = $conn->query($order_query);

if ($order_result->num_rows === 0) {
    redirect('orders.php');
}

$order = $order_result->fetch_assoc();

// Get order items
$items_query = "SELECT * FROM order_items WHERE order_id = $order_id";
$items_result = $conn->query($items_query);
$order_items = [];
while ($row = $items_result->fetch_assoc()) {
    $order_items[] = $row;
}

// Get product details for order items (including images)
$product_details_query = "SELECT oi.*, p.thumbnail, p.description FROM order_items oi
                          JOIN products p ON oi.product_id = p.id
                          WHERE oi.order_id = $order_id";
$product_details_result = $conn->query($product_details_query);
$product_details = [];
while ($row = $product_details_result->fetch_assoc()) {
    $product_details[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Shoscho Fashion Hub</title>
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
        </div>
    </nav>

    <div class="container py-5">
        <a href="orders.php" class="btn btn-outline-secondary mb-4">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>

        <div class="row">
            <div class="col-lg-8 col-md-12 mb-4">
                <!-- Order Information -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <strong>Order Number:</strong><br>
                                <?php echo htmlspecialchars($order['order_number']); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Order Date:</strong><br>
                                <?php echo date('d M Y H:i', strtotime($order['created_at'])); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Payment Method:</strong><br>
                                <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['payment_method']))); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Transaction ID:</strong><br>
                                <?php echo htmlspecialchars($order['transaction_id'] ?? 'N/A'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Items</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order_items as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                            <td><?php echo formatPrice($item['product_price']); ?></td>
                                            <td><?php echo $item['quantity']; ?></td>
                                            <td><?php echo formatPrice($item['product_price'] * $item['quantity']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Product Images Gallery -->
                <?php if (!empty($product_details)): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Product Images</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <?php foreach ($product_details as $product): ?>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="card h-100">
                                            <img src="<?php echo htmlspecialchars($product['thumbnail']); ?>" 
                                                 class="card-img-top" 
                                                 alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                                 style="height: 250px; object-fit: cover;">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h6>
                                                <p class="card-text text-muted small">
                                                    <?php 
                                                    $description = $product['description'] ?? '';
                                                    echo strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                                                    ?>
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="badge bg-primary">Qty: <?php echo $product['quantity']; ?></span>
                                                    <span class="text-success fw-bold"><?php echo formatPrice($product['product_price']); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Shipping Information -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Phone Number:</strong><br>
                            <?php echo htmlspecialchars($order['customer_phone']); ?>
                        </p>
                        <p class="mb-0">
                            <strong>Address:</strong><br>
                            <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4 col-md-12">
                <div class="card sticky-top">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal:</span>
                            <span><?php echo formatPrice($order['total_amount']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax:</span>
                            <span><?php echo formatPrice($order['tax_amount']); ?></span>
                        </div>
                        <?php if ($order['discount_amount'] > 0): ?>
                            <div class="d-flex justify-content-between mb-3 text-success">
                                <span>Discount:</span>
                                <span>-<?php echo formatPrice($order['discount_amount']); ?></span>
                            </div>
                        <?php endif; ?>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong class="h5 text-primary"><?php echo formatPrice($order['final_amount']); ?></strong>
                        </div>

                        <!-- Status Badges -->
                        <div class="mb-4">
                            <h6 class="mb-3">Status</h6>
                            <div class="mb-2">
                                <strong>Payment:</strong><br>
                                <?php 
                                $payment_badge = match($order['payment_status']) {
                                    'completed' => 'success',
                                    'pending' => 'warning',
                                    'failed' => 'danger',
                                    'refunded' => 'info',
                                    default => 'secondary'
                                };
                                $payment_text = match($order['payment_status']) {
                                    'completed' => 'Completed',
                                    'pending' => 'Pending',
                                    'failed' => 'Failed',
                                    'refunded' => 'Refunded',
                                    default => 'Unknown'
                                };
                                ?>
                                <span class="badge bg-<?php echo $payment_badge; ?>"><?php echo $payment_text; ?></span>
                            </div>
                            <div>
                                <strong>Order:</strong><br>
                                <?php 
                                $order_badge = match($order['order_status']) {
                                    'completed' => 'success',
                                    'processing' => 'info',
                                    'pending' => 'warning',
                                    'cancelled' => 'danger',
                                    default => 'secondary'
                                };
                                $order_text = match($order['order_status']) {
                                    'completed' => 'Completed',
                                    'processing' => 'Processing',
                                    'pending' => 'Pending',
                                    'cancelled' => 'Cancelled',
                                    default => 'Unknown'
                                };
                                ?>
                                <span class="badge bg-<?php echo $order_badge; ?>"><?php echo $order_text; ?></span>
                            </div>
                        </div>

                        <a href="orders.php" class="btn btn-outline-primary w-100">
                            View All Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
