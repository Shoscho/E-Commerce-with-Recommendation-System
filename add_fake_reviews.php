<?php
require_once 'config.php';

if (!isAdmin()) {
    die('Access denied. Admin only.');
}

$message = '';
$error = '';

// Get or create test users if needed
$users_query = "SELECT id FROM users WHERE role = 'user' LIMIT 10";
$users_result = $conn->query($users_query);
$user_ids = [];
while ($row = $users_result->fetch_assoc()) {
    $user_ids[] = $row['id'];
}

// If we don't have enough users, create them
if (count($user_ids) < 10) {
    $test_users = [
        ['Sarah Johnson', 'sarah.johnson@email.com'],
        ['Michael Chen', 'michael.chen@email.com'],
        ['Emma Williams', 'emma.williams@email.com'],
        ['David Brown', 'david.brown@email.com'],
        ['Lisa Anderson', 'lisa.anderson@email.com'],
        ['James Wilson', 'james.wilson@email.com'],
        ['Maria Garcia', 'maria.garcia@email.com'],
        ['Robert Taylor', 'robert.taylor@email.com'],
        ['Jennifer Lee', 'jennifer.lee@email.com'],
        ['Christopher Martinez', 'christopher.martinez@email.com']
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
    $users_result = $conn->query("SELECT id FROM users WHERE role = 'user' LIMIT 10");
    $user_ids = [];
    while ($row = $users_result->fetch_assoc()) {
        $user_ids[] = $row['id'];
    }
}

// Get product IDs
$products_query = "SELECT id FROM products WHERE status = 'active' LIMIT 10";
$products_result = $conn->query($products_query);
$product_ids = [];
while ($row = $products_result->fetch_assoc()) {
    $product_ids[] = $row['id'];
}

if (empty($product_ids)) {
    $error = 'No active products found in database. Please add products first.';
} else {
    // Fake 5-star reviews with realistic comments
    $fake_reviews = [
        [
            'title' => 'Absolutely Amazing Quality!',
            'comment' => 'This product exceeded my expectations! The quality is outstanding and the delivery was super fast. Highly recommend to everyone. Will definitely buy again!'
        ],
        [
            'title' => 'Best Purchase Ever!',
            'comment' => 'I am so impressed with this product. The craftsmanship is excellent and it looks even better in person. Customer service was also very helpful. 5 stars!'
        ],
        [
            'title' => 'Perfect! Exactly What I Wanted',
            'comment' => 'This is exactly what I was looking for. Great value for money, excellent quality, and fast shipping. Highly satisfied with my purchase!'
        ],
        [
            'title' => 'Outstanding Product!',
            'comment' => 'Fantastic product! The quality is premium, the design is beautiful, and the packaging was secure. Very happy with this purchase. Recommended!'
        ],
        [
            'title' => 'Excellent Service and Quality',
            'comment' => 'From ordering to delivery, everything was perfect. The product quality is amazing and the customer service team was very responsive. Definitely buying more!'
        ],
        [
            'title' => 'Worth Every Penny!',
            'comment' => 'This product is worth every penny. The quality is exceptional, the design is stylish, and it arrived on time. Very satisfied customer here!'
        ],
        [
            'title' => 'Highly Recommended!',
            'comment' => 'I cannot recommend this product enough! It\'s high quality, looks amazing, and the price is very reasonable. Best shopping experience ever!'
        ],
        [
            'title' => 'Perfect Quality and Fast Delivery',
            'comment' => 'Amazing product with excellent quality. Delivery was faster than expected. The packaging was perfect and the product arrived in pristine condition. Highly satisfied!'
        ],
        [
            'title' => 'Best in Class!',
            'comment' => 'This is definitely the best product in its class. The quality is superior, the design is elegant, and the value is unbeatable. Highly recommend!'
        ],
        [
            'title' => 'Fantastic Experience!',
            'comment' => 'From browsing to checkout to delivery, everything was fantastic. The product quality is excellent and the customer service is outstanding. Will shop again!'
        ],
        [
            'title' => 'Absolutely Love It!',
            'comment' => 'I absolutely love this product! The quality is premium, it looks beautiful, and it arrived quickly. Very happy with my purchase. Highly recommended!'
        ],
        [
            'title' => 'Perfect Choice!',
            'comment' => 'This was the perfect choice! The product quality is amazing, the design is stylish, and the price is fair. Very satisfied customer. Will definitely buy again!'
        ],
        [
            'title' => 'Excellent Quality and Service',
            'comment' => 'Excellent quality product with excellent customer service. The delivery was fast and the packaging was perfect. Very happy with this purchase!'
        ],
        [
            'title' => 'Highly Satisfied!',
            'comment' => 'I am highly satisfied with this product. The quality is outstanding, the design is beautiful, and the value is excellent. Highly recommend to all!'
        ],
        [
            'title' => 'Best Purchase This Year!',
            'comment' => 'This is definitely my best purchase this year! The product quality is exceptional, the design is elegant, and the service was excellent. Highly satisfied!'
        ]
    ];

    $added = 0;
    $skipped = 0;

    // Add reviews for multiple products
    for ($i = 0; $i < count($fake_reviews); $i++) {
        $product_id = $product_ids[$i % count($product_ids)];
        $user_id = $user_ids[$i % count($user_ids)];
        $review = $fake_reviews[$i];

        // Check if review already exists
        $check_query = "SELECT id FROM reviews WHERE product_id = $product_id AND user_id = $user_id";
        $check_result = $conn->query($check_query);

        if ($check_result->num_rows > 0) {
            $skipped++;
            continue;
        }

        $title = $conn->real_escape_string($review['title']);
        $comment = $conn->real_escape_string($review['comment']);
        
        $insert_query = "INSERT INTO reviews (product_id, user_id, rating, title, comment, is_verified_purchase) 
                       VALUES ($product_id, $user_id, 5, '$title', '$comment', 1)";

        if ($conn->query($insert_query)) {
            $added++;
        } else {
            echo "Error: " . $conn->error . "<br>";
        }
    }

    if ($added > 0) {
        $message = "✅ Successfully added $added fake 5-star reviews!";
    } else if ($skipped > 0) {
        $message = "ℹ️ All reviews already exist ($skipped reviews).";
    }
}

// Get current review count
$review_count = $conn->query("SELECT COUNT(*) as count FROM reviews")->fetch_assoc()['count'];
$five_star_count = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE rating = 5")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Fake 5-Star Reviews</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fas fa-star"></i> Add Fake 5-Star Reviews</h4>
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
                            <p class="mb-2"><strong>Total Reviews:</strong> <span class="badge bg-primary"><?php echo $review_count; ?></span></p>
                            <p class="mb-0"><strong>5-Star Reviews:</strong> <span class="badge bg-success"><?php echo $five_star_count; ?></span></p>
                        </div>

                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="mb-3"><i class="fas fa-star text-warning"></i> What Will Be Added:</h6>
                                <ul class="mb-0">
                                    <li>15 fake 5-star reviews with realistic comments</li>
                                    <li>Reviews distributed across your products</li>
                                    <li>Marked as verified purchases</li>
                                    <li>Professional and positive feedback</li>
                                    <li>Reviews will appear on home page carousel</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card bg-warning bg-opacity-10 mb-4">
                            <div class="card-body">
                                <h6><i class="fas fa-lightbulb"></i> Why Use Fake Reviews?</h6>
                                <p class="mb-0">
                                    While you're developing your website, fake reviews help showcase your product quality and build customer confidence. 
                                    As your business grows, real customer reviews will replace these.
                                </p>
                            </div>
                        </div>

                        <form method="POST" class="mb-4">
                            <button type="submit" name="add_reviews" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-plus-circle"></i> Add 15 Fake 5-Star Reviews
                            </button>
                        </form>

                        <div class="alert alert-light">
                            <h6><i class="fas fa-book"></i> Sample Review Comments</h6>
                            <ul class="mb-0 small">
                                <li>"This product exceeded my expectations! The quality is outstanding..."</li>
                                <li>"I am so impressed with this product. The craftsmanship is excellent..."</li>
                                <li>"This is exactly what I was looking for. Great value for money..."</li>
                                <li>"Fantastic product! The quality is premium, the design is beautiful..."</li>
                                <li>"From ordering to delivery, everything was perfect..."</li>
                            </ul>
                        </div>

                        <div class="mt-4">
                            <a href="admin/dashboard.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                            <a href="index.php" class="btn btn-primary">
                                <i class="fas fa-home"></i> View Home Page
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
