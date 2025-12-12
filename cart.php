<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Handle remove from cart
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    $delete_query = "DELETE FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $conn->query($delete_query);
    redirect('cart.php');
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        $product_id = intval($product_id);
        $quantity = intval($quantity);
        
        if ($quantity > 0) {
            $update_query = "UPDATE cart SET quantity = $quantity WHERE user_id = $user_id AND product_id = $product_id";
            $conn->query($update_query);
        } else {
            $delete_query = "DELETE FROM cart WHERE user_id = $user_id AND product_id = $product_id";
            $conn->query($delete_query);
        }
    }
    redirect('cart.php');
}

// Get cart items
$query = "SELECT c.*, p.name, p.price, p.discount_percentage, p.thumbnail FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = $user_id 
          ORDER BY c.added_at DESC";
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

// Handle coupon code
$coupon_discount = 0;
$coupon_message = '';
if (isset($_POST['apply_coupon'])) {
    $coupon_code = sanitize($_POST['coupon_code'] ?? '');
    
    if (!empty($coupon_code)) {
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
                    $date_error = 'Coupon is not yet valid';
                }
            }
            
            if (!empty($coupon['valid_until'])) {
                $valid_until_time = strtotime($coupon['valid_until']);
                if ($valid_until_time && $valid_until_time < time()) {
                    $date_valid = false;
                    $date_error = 'Coupon has expired';
                }
            }
            
            // Check usage limit
            $max_usage = intval($coupon['max_usage'] ?? -1);
            $current_usage = intval($coupon['current_usage'] ?? 0);
            $usage_valid = ($max_usage == -1 || $current_usage < $max_usage);
            
            // Check minimum purchase amount
            $min_amount = floatval($coupon['min_purchase_amount'] ?? 0);
            $amount_valid = ($min_amount <= $total_amount);
            
            if ($date_valid && $usage_valid && $amount_valid) {
                // Apply discount
                if ($coupon['discount_type'] === 'percentage') {
                    $coupon_discount = $total_amount * floatval($coupon['discount_value']) / 100;
                } else {
                    $coupon_discount = floatval($coupon['discount_value']);
                }
                $_SESSION['coupon_code'] = $coupon_code;
                $_SESSION['coupon_discount'] = $coupon_discount;
                $coupon_message = 'Coupon applied successfully!';
            } else {
                if (!$date_valid) {
                    $coupon_message = $date_error ?: 'Coupon code is expired or not yet valid';
                } elseif (!$usage_valid) {
                    $coupon_message = 'Coupon code has reached its usage limit';
                } elseif (!$amount_valid) {
                    $coupon_message = 'Coupon requires minimum purchase of ' . CURRENCY_SYMBOL . number_format($min_amount, 2);
                } else {
                    $coupon_message = 'Coupon code is not valid for this purchase';
                }
            }
        } else {
            $coupon_message = 'Invalid coupon code';
        }
    }
}

// Get applied coupon from session
if (isset($_SESSION['coupon_code'])) {
    $coupon_discount = $_SESSION['coupon_discount'] ?? 0;
}

// Handle error messages
$error_message = '';
if (isset($_GET['error']) && $_GET['error'] === 'size_required') {
    $error_message = 'Please select a size before adding to cart';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Shoscho Fashion Hub</title>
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
                        <a class="nav-link active" href="cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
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
        <h2 class="mb-4">My Shopping Cart</h2>

        <?php if (empty($cart_items)): ?>
            <div class="alert alert-info">
                Your cart is empty. <a href="products.php">Browse products</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8 col-md-12 mb-4">
                    <form method="POST">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Size</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo htmlspecialchars($item['thumbnail']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 60px; height: 60px; object-fit: cover;" class="me-3">
                                                    <div>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($item['size'] ?? 'N/A'); ?></td>
                                            <td><?php echo formatPrice($item['discounted_price']); ?></td>
                                            <td>
                                                <input type="number" name="quantity[<?php echo $item['product_id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="form-control" style="width: 80px;">
                                            </td>
                                            <td><?php echo formatPrice($item['item_total']); ?></td>
                                            <td>
                                                <a href="cart.php?remove=<?php echo $item['product_id']; ?>" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                    </form>
                </div>

                <div class="col-lg-4 col-md-12">
                    <!-- Coupon Code Section -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Apply Coupon Code</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" name="coupon_code" placeholder="Enter coupon code">
                                    <button class="btn btn-outline-secondary" type="submit" name="apply_coupon">Apply</button>
                                </div>
                            </form>
                            <?php if (!empty($coupon_message)): ?>
                                <div class="alert alert-<?php echo strpos($coupon_message, 'successfully') !== false ? 'success' : 'danger'; ?> mb-0 py-2">
                                    <small><?php echo htmlspecialchars($coupon_message); ?></small>
                                </div>
                            <?php endif; ?>
                            <?php if (isset($_SESSION['coupon_code'])): ?>
                                <div class="alert alert-success mt-2 mb-0 py-2">
                                    <small><i class="fas fa-check-circle"></i> Coupon applied: <strong><?php echo htmlspecialchars($_SESSION['coupon_code']); ?></strong></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="card">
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
                                <span><?php echo formatPrice($total_amount * TAX_PERCENTAGE / 100); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>VAT (<?php echo VAT_PERCENTAGE; ?>%):</span>
                                <span><?php echo formatPrice($total_amount * VAT_PERCENTAGE / 100); ?></span>
                            </div>
                            <?php if ($coupon_discount > 0): ?>
                                <div class="d-flex justify-content-between mb-3 text-success">
                                    <span>Discount:</span>
                                    <span>-<?php echo formatPrice($coupon_discount); ?></span>
                                </div>
                            <?php endif; ?>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total:</strong>
                                <strong><?php echo formatPrice($total_amount + ($total_amount * TAX_PERCENTAGE / 100) + ($total_amount * VAT_PERCENTAGE / 100) - $coupon_discount); ?></strong>
                            </div>
                            <a href="checkout.php" class="btn btn-primary w-100">
                                <i class="fas fa-credit-card"></i> Proceed to Checkout
                            </a>
                            <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
