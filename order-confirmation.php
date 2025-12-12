<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = intval($_GET['order_id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($order_id === 0) {
    redirect('dashboard.php');
}

// Get order
$order_query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = $conn->query($order_query);

if ($order_result->num_rows === 0) {
    redirect('dashboard.php');
}

$order = $order_result->fetch_assoc();

// Calculate final amount with discount
$subtotal = $order['total_amount'];
$tax = isset($order['tax_amount']) ? $order['tax_amount'] : 0;
$coupon_discount = isset($order['discount_amount']) ? $order['discount_amount'] : 0;

// Calculate final amount: Subtotal + Tax - Coupon Discount
$final_amount = $subtotal + $tax - $coupon_discount;

// Get order items
$items_query = "SELECT * FROM order_items WHERE order_id = $order_id";
$items_result = $conn->query($items_query);
$order_items = [];
while ($row = $items_result->fetch_assoc()) {
    $order_items[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Shoscho Fashion Hub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-lg">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        </div>
                        <h2 class="mb-3">✅ Order Successfully Confirmed!</h2>
                        <p class="lead text-muted mb-4">Your order is being processed. You will receive your download link shortly.</p>

                        <div class="alert alert-info">
                            <h5>Order Details</h5>
                            <p class="mb-2"><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                            <p class="mb-2"><strong>Transaction ID:</strong> <?php echo htmlspecialchars($order['transaction_id']); ?></p>
                            
                            <!-- Order Amount Breakdown -->
                            <div class="mt-3 pt-3 border-top">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span><?php echo formatPrice($subtotal); ?></span>
                                </div>
                                <?php if ($tax > 0): ?>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax:</span>
                                        <span><?php echo formatPrice($tax); ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($coupon_discount > 0): ?>
                                    <div class="d-flex justify-content-between mb-2 text-success">
                                        <span>Coupon Discount (<?php echo htmlspecialchars($order['coupon_code'] ?? 'Applied'); ?>):</span>
                                        <span>-<?php echo formatPrice($coupon_discount); ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                    <strong>Final Amount Paid:</strong>
                                    <strong class="text-primary"><?php echo formatPrice($final_amount); ?></strong>
                                </div>
                            </div>
                            
                            <p class="mb-0 mt-3"><strong>Order Date:</strong> <?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></p>
                        </div>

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

                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="generate-receipt.php?order_id=<?php echo $order_id; ?>" class="btn btn-success btn-lg" target="_blank">
                                <i class="fas fa-file-pdf"></i> Download Receipt (PDF)
                            </a>
                            <a href="orders.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-box"></i> View My Orders
                            </a>
                            <a href="products.php" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
                        </div>

                        <div class="alert alert-info mt-4">
                            <small>
                                <strong>Note:</strong> Your download link will be available in your dashboard. A confirmation email has been sent to your email address.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
