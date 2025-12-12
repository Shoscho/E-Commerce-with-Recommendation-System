<?php
require_once 'config.php';

// Check if user is admin
if (!isAdmin()) {
    die('Access denied. Admin only.');
}

$message = '';
$error = '';

// Get or create test users if needed
$users_query = "SELECT id FROM users WHERE role = 'user' LIMIT 5";
$users_result = $conn->query($users_query);
$user_ids = [];
while ($row = $users_result->fetch_assoc()) {
    $user_ids[] = $row['id'];
}

// If we don't have enough users, create them
if (count($user_ids) < 5) {
    $test_users = [
        ['Sarah Johnson', 'sarah.johnson@email.com'],
        ['Michael Chen', 'michael.chen@email.com'],
        ['Emma Williams', 'emma.williams@email.com'],
        ['David Brown', 'david.brown@email.com'],
        ['Lisa Anderson', 'lisa.anderson@email.com']
    ];

    foreach ($test_users as $user) {
        $check_query = "SELECT id FROM users WHERE email = '{$user[1]}'";
        $check_result = $conn->query($check_query);
        
        if ($check_result->num_rows === 0) {
            $hashed_password = password_hash('password123', PASSWORD_BCRYPT);
            $insert_query = "INSERT INTO users (name, email, password, role) VALUES ('{$user[0]}', '{$user[1]}', '$hashed_password', 'user')";
            $conn->query($insert_query);
        }
    }

    // Refresh user IDs
    $users_result = $conn->query("SELECT id FROM users WHERE role = 'user' LIMIT 5");
    $user_ids = [];
    while ($row = $users_result->fetch_assoc()) {
        $user_ids[] = $row['id'];
    }
}

// Get product IDs
$products_query = "SELECT id FROM products WHERE status = 'active' LIMIT 5";
$products_result = $conn->query($products_query);
$product_ids = [];
while ($row = $products_result->fetch_assoc()) {
    $product_ids[] = $row['id'];
}

if (empty($product_ids)) {
    $error = 'No active products found in database. Please add products first.';
} else {
    // Sample reviews to add
    $reviews = [
        [
            'product_id' => $product_ids[0],
            'user_id' => $user_ids[0],
            'rating' => 5,
            'title' => 'Excellent Quality!',
            'comment' => 'Amazing product! The quality is outstanding and it arrived quickly. Highly recommend to everyone!'
        ],
        [
            'product_id' => $product_ids[0],
            'user_id' => $user_ids[1],
            'rating' => 5,
            'title' => 'Perfect Purchase',
            'comment' => 'Exactly what I was looking for. Great value for money and excellent customer service. Will buy again!'
        ],
        [
            'product_id' => $product_ids[1],
            'user_id' => $user_ids[2],
            'rating' => 4,
            'title' => 'Very Good',
            'comment' => 'Good quality product with nice features. Delivery was fast and packaging was secure. Satisfied with my purchase.'
        ],
        [
            'product_id' => $product_ids[2],
            'user_id' => $user_ids[3],
            'rating' => 4,
            'title' => 'Great Product',
            'comment' => 'Really happy with this purchase. The product works as described and looks even better in person.'
        ],
        [
            'product_id' => $product_ids[3],
            'user_id' => $user_ids[4],
            'rating' => 2,
            'title' => 'Disappointed',
            'comment' => 'Product arrived damaged and the quality is not as advertised. Customer service was unhelpful. Not recommended.'
        ],
        [
            'product_id' => $product_ids[4],
            'user_id' => $user_ids[0],
            'rating' => 5,
            'title' => 'Outstanding!',
            'comment' => 'This is the best purchase I have made. Highly satisfied with the quality and service. Definitely buying more!'
        ],
        [
            'product_id' => $product_ids[1],
            'user_id' => $user_ids[1],
            'rating' => 4,
            'title' => 'Recommended',
            'comment' => 'Good product at a reasonable price. Fast shipping and good packaging. Would recommend to friends.'
        ],
        [
            'product_id' => $product_ids[2],
            'user_id' => $user_ids[2],
            'rating' => 5,
            'title' => 'Fantastic!',
            'comment' => 'Exceeded my expectations! The quality is premium and the customer service is excellent. Will definitely order again.'
        ]
    ];

    $added = 0;
    $skipped = 0;

    foreach ($reviews as $review) {
        // Check if review already exists
        $check_query = "SELECT id FROM reviews WHERE product_id = {$review['product_id']} AND user_id = {$review['user_id']}";
        $check_result = $conn->query($check_query);

        if ($check_result->num_rows > 0) {
            $skipped++;
            continue;
        }

        $title = $conn->real_escape_string($review['title']);
        $comment = $conn->real_escape_string($review['comment']);
        
        $insert_query = "INSERT INTO reviews (product_id, user_id, rating, title, comment, is_verified_purchase) 
                       VALUES ({$review['product_id']}, {$review['user_id']}, {$review['rating']}, 
                               '$title', '$comment', 1)";

        if ($conn->query($insert_query)) {
            $added++;
        } else {
            echo "Error: " . $conn->error . "<br>";
        }
    }

    if ($added > 0) {
        $message = "✅ Successfully added $added reviews!";
    } else if ($skipped > 0) {
        $message = "ℹ️ All reviews already exist ($skipped reviews).";
    }
}

// Get current review count
$review_count = $conn->query("SELECT COUNT(*) as count FROM reviews")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Reviews</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fas fa-star"></i> Setup Customer Reviews</h4>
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

                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle"></i> Current Status</h5>
                            <p class="mb-0"><strong>Total Reviews in Database:</strong> <span class="badge bg-primary"><?php echo $review_count; ?></span></p>
                        </div>

                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="mb-3">Sample Reviews Added:</h6>
                                <ul class="mb-0">
                                    <li>⭐⭐⭐⭐⭐ 3 excellent (5-star) reviews</li>
                                    <li>⭐⭐⭐⭐ 3 good (4-star) reviews</li>
                                    <li>⭐⭐ 1 negative (2-star) review</li>
                                    <li>Total: 8 sample reviews</li>
                                </ul>
                            </div>
                        </div>

                        <div class="alert alert-success">
                            <h6><i class="fas fa-check-circle"></i> Reviews have been added!</h6>
                            <p class="mb-2">The customer reviews section on the home page should now display reviews with left/right navigation.</p>
                            <p class="mb-0">
                                <a href="index.php" class="btn btn-success btn-sm">
                                    <i class="fas fa-home"></i> View Home Page
                                </a>
                            </p>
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
