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

// Handle payment confirmation - Auto-complete payment for all methods
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_payment'])) {
    $transaction_id = sanitize($_POST['transaction_id'] ?? '');

    if (empty($transaction_id)) {
        $error = 'Transaction ID is required';
    } else {
        // Update order status to completed
        $update_query = "UPDATE orders SET payment_status = 'completed', transaction_id = '$transaction_id', order_status = 'processing' WHERE id = $order_id";
        
        if ($conn->query($update_query)) {
            // Update product download counts
            $items_query = "SELECT product_id, quantity FROM order_items WHERE order_id = $order_id";
            $items_result = $conn->query($items_query);
            
            while ($item = $items_result->fetch_assoc()) {
                $update_downloads = "UPDATE products SET downloads_count = downloads_count + {$item['quantity']} WHERE id = {$item['product_id']}";
                $conn->query($update_downloads);
            }

            redirect("order-confirmation.php?order_id=$order_id");
        } else {
            $error = 'Failed to update payment status';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Shoscho Fashion Hub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Payment Confirmation</h4>
                    </div>
                    <div class="card-body">
                        <!-- Order Summary -->
                        <div class="card mb-4 border-light">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Order Summary</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-2">
                                    <div class="col-6">Order Number:</div>
                                    <div class="col-6 text-end"><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-6">Subtotal:</div>
                                    <div class="col-6 text-end"><?php echo formatPrice($subtotal); ?></div>
                                </div>
                                <?php if ($tax > 0): ?>
                                    <div class="row mb-2">
                                        <div class="col-6">Tax:</div>
                                        <div class="col-6 text-end"><?php echo formatPrice($tax); ?></div>
                                    </div>
                                <?php endif; ?>
                                <?php if ($coupon_discount > 0): ?>
                                    <div class="row mb-2">
                                        <div class="col-6">Coupon Discount (<?php echo htmlspecialchars($order['coupon_code'] ?? 'Applied'); ?>):</div>
                                        <div class="col-6 text-end text-success"><strong>-<?php echo formatPrice($coupon_discount); ?></strong></div>
                                    </div>
                                <?php endif; ?>
                                <hr>
                                <div class="row">
                                    <div class="col-6"><strong>Final Amount to Pay:</strong></div>
                                    <div class="col-6 text-end"><strong class="text-primary" style="font-size: 1.2rem;"><?php echo formatPrice($final_amount); ?></strong></div>
                                </div>
                            </div>
                        </div>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <div class="payment-instructions mb-4">
                            <h6>Payment Instructions</h6>
                            
                            <?php if ($order['payment_method'] === 'bkash'): ?>
                                <div class="alert alert-warning">
                                    <strong>bKash Payment:</strong><br>
                                    1. Open your bKash app<br>
                                    2. Select "Send Money" or "Pay Bill"<br>
                                    3. Number: <strong>01739221786</strong><br>
                                    4. Amount: <strong><?php echo formatPrice($final_amount); ?></strong><br>
                                    5. Reference: <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                                </div>
                            <?php elseif ($order['payment_method'] === 'nagad'): ?>
                                <div class="alert alert-warning">
                                    <strong>Nagad Payment:</strong><br>
                                    1. Open your Nagad app<br>
                                    2. Select "Send Money"<br>
                                    3. Number: <strong>01700-000000</strong><br>
                                    4. Amount: <strong><?php echo formatPrice($final_amount); ?></strong><br>
                                    5. Reference: <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                                </div>
                            <?php elseif ($order['payment_method'] === 'bank_transfer'): ?>
                                <div class="alert alert-warning">
                                    <strong>Bank Transfer:</strong><br>
                                    Bank Name: XYZ Bank<br>
                                    Account Number: 1234567890<br>
                                    Routing Number: 123456<br>
                                    Amount: <strong><?php echo formatPrice($final_amount); ?></strong><br>
                                    Reference: <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                                </div>
                            <?php endif; ?>
                        </div>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="transaction_id" class="form-label">Transaction ID / Receipt Number</label>
                                <input type="text" class="form-control" id="transaction_id" name="transaction_id" placeholder="Enter your transaction ID" required>
                                <small class="text-muted">Enter the transaction ID after completing the payment</small>
                            </div>

                            <button type="submit" name="confirm_payment" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-check"></i> Confirm Payment
                            </button>
                        </form>

                        <div class="alert alert-info mt-4">
                            <small>
                                <strong>Note:</strong> After your payment is successful, your order will be processed and you will receive your download link.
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
