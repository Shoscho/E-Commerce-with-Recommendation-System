<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success = false;

// Get user data
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();

// Get cart items
$query = "SELECT c.*, p.name, p.price, p.discount_percentage FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = $user_id";
$result = $conn->query($query);
$cart_items = [];
$total_amount = 0;

while ($row = $result->fetch_assoc()) {
    $discounted_price = $row['price'] - ($row['price'] * $row['discount_percentage'] / 100);
    $item_total = $discounted_price * $row['quantity'];
    $total_amount += $item_total;
    $row['discounted_price'] = $discounted_price;
    $row['item_total'] = $item_total;
    $cart_items[] = $row;
}

if (empty($cart_items)) {
    redirect('cart.php');
}

// Calculate totals
$tax_amount = $total_amount * TAX_PERCENTAGE / 100;
$vat_amount = $total_amount * VAT_PERCENTAGE / 100;
$final_amount = $total_amount + $tax_amount + $vat_amount;

// Handle coupon
$coupon_discount = 0;
if (isset($_POST['apply_coupon'])) {
    $coupon_code = sanitize($_POST['coupon_code'] ?? '');
    
    if (!empty($coupon_code)) {
        // Simplified coupon query - check only code and active status
        $coupon_query = "SELECT * FROM coupons WHERE code = '$coupon_code' AND is_active = TRUE";
        $coupon_result = $conn->query($coupon_query);
        
        if ($coupon_result->num_rows > 0) {
            $coupon = $coupon_result->fetch_assoc();
            
            // Check date validity
            $date_valid = true;
            $date_error = '';
            
            if (!empty($coupon['valid_from'])) {
                $valid_from_time = strtotime($coupon['valid_from']);
                if ($valid_from_time && $valid_from_time > time()) {
                    $date_valid = false;
                    $date_error = 'Coupon is not yet valid (starts ' . date('M d, Y', $valid_from_time) . ')';
                }
            }
            
            if (!empty($coupon['valid_until'])) {
                $valid_until_time = strtotime($coupon['valid_until']);
                if ($valid_until_time && $valid_until_time < time()) {
                    $date_valid = false;
                    $date_error = 'Coupon has expired (expired ' . date('M d, Y', $valid_until_time) . ')';
                }
            }
            
            // Check usage limit (default to unlimited if max_usage is NULL or -1)
            $max_usage = intval($coupon['max_usage'] ?? -1);
            $current_usage = intval($coupon['current_usage'] ?? 0);
            $usage_valid = ($max_usage == -1 || $current_usage < $max_usage);
            
            // Check minimum purchase amount (default to 0 if NULL)
            $min_amount = floatval($coupon['min_purchase_amount'] ?? 0);
            $amount_valid = ($min_amount <= $total_amount);
            
            if ($date_valid && $usage_valid && $amount_valid) {
                // Apply discount
                if ($coupon['discount_type'] === 'percentage') {
                    $coupon_discount = $total_amount * floatval($coupon['discount_value']) / 100;
                } else {
                    $coupon_discount = floatval($coupon['discount_value']);
                }
                $final_amount = $final_amount - $coupon_discount;
                $_SESSION['coupon_code'] = $coupon_code;
                $_SESSION['coupon_discount'] = $coupon_discount;
            } else {
                // Provide specific error message
                if (!$date_valid) {
                    $errors[] = $date_error ?: 'Coupon code is expired or not yet valid';
                } elseif (!$usage_valid) {
                    $errors[] = 'Coupon code has reached its usage limit (' . $current_usage . '/' . $max_usage . ')';
                } elseif (!$amount_valid) {
                    $errors[] = 'Coupon requires minimum purchase of ' . CURRENCY_SYMBOL . number_format($min_amount, 2) . ' (current: ' . CURRENCY_SYMBOL . number_format($total_amount, 2) . ')';
                } else {
                    $errors[] = 'Coupon code is not valid for this purchase';
                }
            }
        } else {
            $errors[] = 'Invalid coupon code';
        }
    }
}

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $payment_method = sanitize($_POST['payment_method'] ?? '');
    $shipping_address = sanitize($_POST['shipping_address'] ?? '');
    $customer_phone = sanitize($_POST['customer_phone'] ?? '');

    if (empty($payment_method)) {
        $errors[] = 'Please select a payment method';
    }
    if (empty($shipping_address)) {
        $errors[] = 'Shipping address is required';
    }
    if (empty($customer_phone)) {
        $errors[] = 'Phone number is required';
    }

    if (empty($errors)) {
        // Generate order number
        $order_number = 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999);
        $coupon_code = $_SESSION['coupon_code'] ?? NULL;
        $coupon_discount = $_SESSION['coupon_discount'] ?? 0;

        // Create order
        $insert_query = "INSERT INTO orders (
            order_number, user_id, total_amount, tax_amount, discount_amount, final_amount,
            payment_method, payment_status, order_status, customer_email, customer_phone,
            shipping_address, coupon_code
        ) VALUES (
            '$order_number', $user_id, $total_amount, $tax_amount, $coupon_discount, $final_amount,
            '$payment_method', 'pending', 'pending', '{$user['email']}', '$customer_phone',
            '$shipping_address', '$coupon_code'
        )";

        if ($conn->query($insert_query)) {
            $order_id = $conn->insert_id;

            // Check if order_items table has size column
            $orderItemsColumns = $conn->query("SHOW COLUMNS FROM order_items");
            $hasSize = false;
            while ($column = $orderItemsColumns->fetch_assoc()) {
                if ($column['Field'] === 'size') {
                    $hasSize = true;
                    break;
                }
            }

            if (!$hasSize) {
                // Add size column if it doesn't exist
                $conn->query("ALTER TABLE order_items ADD COLUMN size VARCHAR(10) AFTER quantity");
            }

            // Add order items
            foreach ($cart_items as $item) {
                $item_size = isset($item['size']) ? "'{$item['size']}'" : "NULL";
                $item_insert = "INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, size) 
                               VALUES ($order_id, {$item['product_id']}, '{$item['name']}', {$item['discounted_price']}, {$item['quantity']}, $item_size)";
                $conn->query($item_insert);

                // Create download records
                $download_insert = "INSERT INTO downloads (user_id, product_id, order_id) 
                                   VALUES ($user_id, {$item['product_id']}, $order_id)";
                $conn->query($download_insert);
            }

            // Update coupon usage
            if ($coupon_code) {
                $update_coupon = "UPDATE coupons SET current_usage = current_usage + 1 WHERE code = '$coupon_code'";
                $conn->query($update_coupon);
            }

            // Clear cart
            $clear_cart = "DELETE FROM cart WHERE user_id = $user_id";
            $conn->query($clear_cart);

            // Clear session
            unset($_SESSION['coupon_code']);
            unset($_SESSION['coupon_discount']);

            // Redirect to payment
            redirect("payment.php?order_id=$order_id");
        } else {
            $errors[] = 'Failed to create order: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Shoscho Fashion Hub</title>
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
        <h2 class="mb-4">Checkout</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php foreach ($errors as $error): ?>
                    <div>• <?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8 col-md-12 mb-4">
                <form method="POST">
                    <!-- Shipping Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Shipping Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="customer_phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="customer_phone" name="customer_phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="shipping_address" class="form-label">Shipping Address</label>
                                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Payment Method</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="bkash" value="bkash" required>
                                <label class="form-check-label" for="bkash">
                                    <i class="fas fa-mobile-alt"></i> bKash
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="nagad" value="nagad">
                                <label class="form-check-label" for="nagad">
                                    <i class="fas fa-mobile-alt"></i> Nagad
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="bank" value="bank_transfer">
                                <label class="form-check-label" for="bank">
                                    <i class="fas fa-university"></i> Bank Transfer
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Coupon Code -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Coupon Code (Optional)</h5>
                        </div>
                        <div class="card-body">
                            <div class="input-group">
                                <input type="text" class="form-control" name="coupon_code" placeholder="Enter coupon code">
                                <button class="btn btn-outline-secondary" type="submit" name="apply_coupon">Apply</button>
                            </div>
                            <?php if (isset($_SESSION['coupon_code'])): ?>
                                <small class="text-success mt-2">Coupon applied: <?php echo htmlspecialchars($_SESSION['coupon_code']); ?></small>
                            <?php endif; ?>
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
                                        <?php foreach ($cart_items as $item): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                                <td><?php echo formatPrice($item['discounted_price']); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td><?php echo formatPrice($item['item_total']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="place_order" class="btn btn-success btn-lg w-100">
                        <i class="fas fa-check"></i> Place Order
                    </button>
                </form>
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
                            <span><?php echo formatPrice($total_amount); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax (<?php echo TAX_PERCENTAGE; ?>%):</span>
                            <span><?php echo formatPrice($tax_amount); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>VAT (<?php echo VAT_PERCENTAGE; ?>%):</span>
                            <span><?php echo formatPrice($vat_amount); ?></span>
                        </div>
                        <?php if (isset($_SESSION['coupon_discount']) && $_SESSION['coupon_discount'] > 0): ?>
                            <div class="d-flex justify-content-between mb-3 text-success">
                                <span>Discount:</span>
                                <span>-<?php echo formatPrice($_SESSION['coupon_discount']); ?></span>
                            </div>
                        <?php endif; ?>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong class="h5 text-primary"><?php echo formatPrice($final_amount); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
