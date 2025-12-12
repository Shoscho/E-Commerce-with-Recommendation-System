<?php
require_once 'config.php';

if (!isAdmin()) {
    die('Access denied. Admin only.');
}

$message = '';
$error = '';

// Check current review count
$check_query = "SELECT COUNT(*) as count FROM reviews";
$check_result = $conn->query($check_query);
$current_count = $check_result->fetch_assoc()['count'];

// Handle adding reviews
if (isset($_POST['add_reviews'])) {
    // Get or create test users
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
        $error = 'No active products found. Please add products first.';
    } else if (empty($user_ids)) {
        $error = 'No users found. Please create users first.';
    } else {
        // Fake 5-star reviews
        $fake_reviews = [
            ['Absolutely Amazing Quality!', 'This product exceeded my expectations! The quality is outstanding and the delivery was super fast. Highly recommend to everyone. Will definitely buy again!'],
            ['Best Purchase Ever!', 'I am so impressed with this product. The craftsmanship is excellent and it looks even better in person. Customer service was also very helpful. 5 stars!'],
            ['Perfect! Exactly What I Wanted', 'This is exactly what I was looking for. Great value for money, excellent quality, and fast shipping. Highly satisfied with my purchase!'],
            ['Outstanding Product!', 'Fantastic product! The quality is premium, the design is beautiful, and the packaging was secure. Very happy with this purchase. Recommended!'],
            ['Excellent Service and Quality', 'From ordering to delivery, everything was perfect. The product quality is amazing and the customer service team was very responsive. Definitely buying more!'],
            ['Worth Every Penny!', 'This product is worth every penny. The quality is exceptional, the design is stylish, and it arrived on time. Very satisfied customer here!'],
            ['Highly Recommended!', 'I cannot recommend this product enough! It\'s high quality, looks amazing, and the price is very reasonable. Best shopping experience ever!'],
            ['Perfect Quality and Fast Delivery', 'Amazing product with excellent quality. Delivery was faster than expected. The packaging was perfect and the product arrived in pristine condition. Highly satisfied!'],
            ['Best in Class!', 'This is definitely the best product in its class. The quality is superior, the design is elegant, and the value is unbeatable. Highly recommend!'],
            ['Fantastic Experience!', 'From browsing to checkout to delivery, everything was fantastic. The product quality is excellent and the customer service is outstanding. Will shop again!'],
            ['Absolutely Love It!', 'I absolutely love this product! The quality is premium, it looks beautiful, and it arrived quickly. Very happy with my purchase. Highly recommended!'],
            ['Perfect Choice!', 'This was the perfect choice! The product quality is amazing, the design is stylish, and the price is fair. Very satisfied customer. Will definitely buy again!'],
            ['Excellent Quality and Service', 'Excellent quality product with excellent customer service. The delivery was fast and the packaging was perfect. Very happy with this purchase!'],
            ['Highly Satisfied!', 'I am highly satisfied with this product. The quality is outstanding, the design is beautiful, and the value is excellent. Highly recommend to all!'],
            ['Best Purchase This Year!', 'This is definitely my best purchase this year! The product quality is exceptional, the design is elegant, and the service was excellent. Highly satisfied!']
        ];

        $added = 0;
        $skipped = 0;

        // Add reviews
        for ($i = 0; $i < count($fake_reviews); $i++) {
            $product_id = $product_ids[$i % count($product_ids)];
            $user_id = $user_ids[$i % count($user_ids)];
            
            // Check if review already exists
            $check_query = "SELECT id FROM reviews WHERE product_id = $product_id AND user_id = $user_id";
            $check_result = $conn->query($check_query);

            if ($check_result->num_rows > 0) {
                $skipped++;
                continue;
            }

            $title = $conn->real_escape_string($fake_reviews[$i][0]);
            $comment = $conn->real_escape_string($fake_reviews[$i][1]);
            
            $insert_query = "INSERT INTO reviews (product_id, user_id, rating, title, comment, is_verified_purchase) 
                           VALUES ($product_id, $user_id, 5, '$title', '$comment', 1)";
            
            if ($conn->query($insert_query)) {
                $added++;
            }
        }

        if ($added > 0) {
            $message = "✅ Successfully added $added 5-star reviews! Refresh home page to see them.";
            // Update current count
            $check_result = $conn->query("SELECT COUNT(*) as count FROM reviews");
            $current_count = $check_result->fetch_assoc()['count'];
        } else if ($skipped > 0) {
            $message = "ℹ️ All reviews already exist ($skipped reviews).";
        }
    }
}

// Get review statistics
$five_star_count = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE rating = 5")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Customer Reviews</title>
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
                                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Status -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-muted">Total Reviews</h5>
                                        <h2 class="text-primary"><?php echo $current_count; ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-muted">5-Star Reviews</h5>
                                        <h2 class="text-success"><?php echo $five_star_count; ?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div class="alert alert-info mb-4">
                            <h6><i class="fas fa-info-circle"></i> About This Tool</h6>
                            <p class="mb-2">
                                This tool adds 15 professional 5-star reviews to your home page. These are fake reviews to help showcase your products while you're developing.
                            </p>
                            <p class="mb-0">
                                <strong>After adding reviews:</strong> Go to home page and scroll to "Customer Reviews" section to see them in action!
                            </p>
                        </div>

                        <!-- Add Reviews Button -->
                        <form method="POST" class="mb-4">
                            <button type="submit" name="add_reviews" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-plus-circle"></i> Add 15 Professional 5-Star Reviews
                            </button>
                        </form>

                        <!-- What Will Be Added -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="mb-3"><i class="fas fa-star text-warning"></i> Reviews Include:</h6>
                                <ul class="mb-0">
                                    <li>✅ 15 unique 5-star reviews</li>
                                    <li>✅ Professional customer comments</li>
                                    <li>✅ Realistic review titles</li>
                                    <li>✅ Verified purchase badges</li>
                                    <li>✅ Distributed across products</li>
                                    <li>✅ Beautiful carousel display</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Sample Reviews -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Sample Review Titles</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="small mb-0">
                                            <li>Absolutely Amazing Quality!</li>
                                            <li>Best Purchase Ever!</li>
                                            <li>Perfect! Exactly What I Wanted</li>
                                            <li>Outstanding Product!</li>
                                            <li>Excellent Service and Quality</li>
                                            <li>Worth Every Penny!</li>
                                            <li>Highly Recommended!</li>
                                            <li>Perfect Quality and Fast Delivery</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="small mb-0">
                                            <li>Best in Class!</li>
                                            <li>Fantastic Experience!</li>
                                            <li>Absolutely Love It!</li>
                                            <li>Perfect Choice!</li>
                                            <li>Excellent Quality and Service</li>
                                            <li>Highly Satisfied!</li>
                                            <li>Best Purchase This Year!</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Next Steps -->
                        <div class="alert alert-light">
                            <h6><i class="fas fa-arrow-right"></i> Next Steps:</h6>
                            <ol class="mb-0 small">
                                <li>Click "Add 15 Professional 5-Star Reviews" button above</li>
                                <li>Go to <a href="index.php" target="_blank">home page</a></li>
                                <li>Scroll to "Customer Reviews" section</li>
                                <li>See the beautiful review carousel with 5-star ratings!</li>
                            </ol>
                        </div>

                        <div class="mt-4">
                            <a href="admin/dashboard.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                            <a href="index.php" class="btn btn-primary" target="_blank">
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
