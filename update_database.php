<?php
require_once 'config.php';

$messages = [];
$errors = [];

// Check if cart table has size column
$cartColumns = $conn->query("SHOW COLUMNS FROM cart");
$hasSize = false;

while ($column = $cartColumns->fetch_assoc()) {
    if ($column['Field'] === 'size') {
        $hasSize = true;
        break;
    }
}

// Add size column to cart table if it doesn't exist
if (!$hasSize) {
    if ($conn->query("ALTER TABLE cart ADD COLUMN size VARCHAR(10) AFTER quantity")) {
        $messages[] = "✓ Successfully added 'size' column to cart table";
    } else {
        $errors[] = "✗ Failed to add 'size' column to cart table: " . $conn->error;
    }
} else {
    $messages[] = "✓ 'size' column already exists in cart table";
}

// Check if order_items table has size column
$orderItemsColumns = $conn->query("SHOW COLUMNS FROM order_items");
$hasOrderItemsSize = false;

while ($column = $orderItemsColumns->fetch_assoc()) {
    if ($column['Field'] === 'size') {
        $hasOrderItemsSize = true;
        break;
    }
}

// Add size column to order_items table if it doesn't exist
if (!$hasOrderItemsSize) {
    if ($conn->query("ALTER TABLE order_items ADD COLUMN size VARCHAR(10) AFTER quantity")) {
        $messages[] = "✓ Successfully added 'size' column to order_items table";
    } else {
        $errors[] = "✗ Failed to add 'size' column to order_items table: " . $conn->error;
    }
} else {
    $messages[] = "✓ 'size' column already exists in order_items table";
}

// Update UNIQUE constraint on cart table if needed
$cartIndexes = $conn->query("SHOW INDEXES FROM cart WHERE Key_name = 'unique_user_product'");
if ($cartIndexes->num_rows > 0) {
    // Drop old unique constraint
    $conn->query("ALTER TABLE cart DROP INDEX unique_user_product");
    $messages[] = "✓ Dropped old unique constraint on cart table";
}

// Add new unique constraint that includes size
$conn->query("ALTER TABLE cart ADD UNIQUE KEY unique_user_product_size (user_id, product_id, size)");
$messages[] = "✓ Added new unique constraint (user_id, product_id, size) to cart table";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Update - Shoscho Fashion Hub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-database"></i> Database Update</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($messages)): ?>
                            <div class="alert alert-success">
                                <h5 class="mb-3"><i class="fas fa-check-circle"></i> Success Messages:</h5>
                                <ul class="mb-0">
                                    <?php foreach ($messages as $message): ?>
                                        <li><?php echo htmlspecialchars($message); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <h5 class="mb-3"><i class="fas fa-exclamation-circle"></i> Error Messages:</h5>
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle"></i> Database Update Complete</h5>
                            <p class="mb-0">Your database has been updated to support product sizes in the cart. You can now add products with sizes to your cart!</p>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="index.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-home"></i> Go to Home Page
                            </a>
                            <a href="product-detail.php?id=1" class="btn btn-success btn-lg">
                                <i class="fas fa-shopping-bag"></i> Try Adding Product to Cart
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
